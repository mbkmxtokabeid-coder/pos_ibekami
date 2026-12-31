<?php

namespace App\Services;

use App\Models\EmailInboxMessage;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class HostingerImapService
{
    private $socket = null;
    private int $tagCounter = 0;

    /**
     * Tentukan host & port IMAP dari konfigurasi .env.
     */
    public function getImapConfig(): array
    {
        $smtpHost = trim((string) config('mail.mailers.smtp.host', ''));
        $imapHost = trim((string) env('MAIL_IMAP_HOST', ''));

        if ($imapHost === '') {
            if (stripos($smtpHost, 'hostinger') !== false) {
                $imapHost = 'imap.hostinger.com';
            } elseif (stripos($smtpHost, 'gmail') !== false) {
                $imapHost = 'imap.gmail.com';
            } elseif (str_starts_with(strtolower($smtpHost), 'smtp.')) {
                $imapHost = 'imap.' . substr($smtpHost, 5);
            } else {
                $imapHost = $smtpHost;
            }
        }

        return [
            'host' => $imapHost,
            'port' => (int) env('MAIL_IMAP_PORT', 993),
            'username' => (string) config('mail.mailers.smtp.username', ''),
            'password' => (string) config('mail.mailers.smtp.password', ''),
        ];
    }

    /**
     * Tarik email masuk terbaru dari server IMAP (Hostinger/Gmail) ke tabel email_inbox_messages.
     *
     * @return array{success: bool, synced: int, total_checked: int, message: string}
     */
    public function syncInbox(int $limit = 25): array
    {
        $cfg = $this->getImapConfig();

        if ($cfg['host'] === '' || in_array(strtolower($cfg['host']), ['mailpit', 'localhost', '127.0.0.1'], true)) {
            return [
                'success' => false,
                'synced' => 0,
                'total_checked' => 0,
                'message' => 'IMAP belum tersedia pada mode lokal. Atur MAIL_HOST/MAIL_IMAP_HOST di .env untuk sinkronisasi Inbox.',
            ];
        }

        if ($cfg['username'] === '' || $cfg['password'] === '' || $cfg['username'] === 'null' || $cfg['password'] === 'null') {
            return [
                'success' => false,
                'synced' => 0,
                'total_checked' => 0,
                'message' => 'MAIL_USERNAME atau MAIL_PASSWORD belum diisi pada file .env.',
            ];
        }

        try {
            $context = stream_context_create([
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                ],
            ]);

            $errno = 0;
            $errstr = '';
            $this->socket = @stream_socket_client(
                "ssl://{$cfg['host']}:{$cfg['port']}",
                $errno,
                $errstr,
                12,
                STREAM_CLIENT_CONNECT,
                $context
            );

            if (!$this->socket) {
                return [
                    'success' => false,
                    'synced' => 0,
                    'total_checked' => 0,
                    'message' => "Gagal terhubung ke server IMAP {$cfg['host']}:{$cfg['port']} ({$errstr}).",
                ];
            }

            stream_set_timeout($this->socket, 15);
            // Baca greeting banner server
            $this->readLine();

            // Login
            $loginResp = $this->sendCommand('LOGIN ' . $this->quote($cfg['username']) . ' ' . $this->quote($cfg['password']));
            if (!$this->isOk($loginResp)) {
                $this->disconnect();
                return [
                    'success' => false,
                    'synced' => 0,
                    'total_checked' => 0,
                    'message' => 'Login IMAP ditolak. Periksa MAIL_USERNAME dan MAIL_PASSWORD di .env.',
                ];
            }

            // Select INBOX (read-only via EXAMINE agar status dibaca di webmail tidak berubah)
            $selResp = $this->sendCommand('EXAMINE INBOX');
            if (!$this->isOk($selResp)) {
                $this->disconnect();
                return [
                    'success' => false,
                    'synced' => 0,
                    'total_checked' => 0,
                    'message' => 'Gagal membuka folder INBOX pada server IMAP.',
                ];
            }

            // Ambil semua UID pesan di INBOX
            $searchResp = $this->sendCommand('UID SEARCH ALL');
            $uids = $this->parseSearchUids($searchResp);

            if (empty($uids)) {
                $this->disconnect();
                return [
                    'success' => true,
                    'synced' => 0,
                    'total_checked' => 0,
                    'message' => 'Inbox sudah terbaru (belum ada pesan masuk).',
                ];
            }

            // Ambil N pesan paling baru
            $recentUids = array_slice(array_reverse($uids), 0, $limit);
            $existingKeys = EmailInboxMessage::whereIn('message_uid', array_map(fn ($u) => 'imap:' . $u, $recentUids))
                ->pluck('message_uid')
                ->flip()
                ->all();

            $synced = 0;
            foreach ($recentUids as $uid) {
                $uidKey = 'imap:' . $uid;
                if (isset($existingKeys[$uidKey])) {
                    continue;
                }

                $rawEmail = $this->fetchRawMessage($uid);
                if ($rawEmail === null || trim($rawEmail) === '') {
                    continue;
                }

                $parsed = $this->parseRawEmail($rawEmail);

                EmailInboxMessage::updateOrCreate(
                    ['message_uid' => $uidKey],
                    [
                        'message_id' => $parsed['message_id'],
                        'in_reply_to' => $parsed['in_reply_to'],
                        'from_email' => $parsed['from_email'],
                        'from_name' => $parsed['from_name'],
                        'subjek' => $parsed['subjek'],
                        'snippet' => $parsed['snippet'],
                        'body_text' => $parsed['body_text'],
                        'body_html' => $parsed['body_html'],
                        'is_read' => false,
                        'is_bounce' => $parsed['is_bounce'],
                        'received_at' => $parsed['received_at'],
                    ]
                );
                $synced++;
            }

            $this->disconnect();

            return [
                'success' => true,
                'synced' => $synced,
                'total_checked' => count($recentUids),
                'message' => $synced > 0
                    ? "{$synced} email masuk baru berhasil disinkronkan ke Inbox."
                    : 'Inbox sudah paling baru (tidak ada email masuk baru).',
            ];
        } catch (\Throwable $e) {
            $this->disconnect();
            Log::warning('HostingerImapService syncInbox failed: ' . $e->getMessage());
            return [
                'success' => false,
                'synced' => 0,
                'total_checked' => 0,
                'message' => 'Gagal sinkronisasi Inbox IMAP: ' . mb_substr($e->getMessage(), 0, 220),
            ];
        }
    }

    private function quote(string $str): string
    {
        return '"' . str_replace(['\\', '"'], ['\\\\', '\\"'], $str) . '"';
    }

    private function readLine(): string
    {
        if (!$this->socket) {
            return '';
        }
        $line = fgets($this->socket);
        return $line === false ? '' : $line;
    }

    private function sendCommand(string $cmd): array
    {
        $this->tagCounter++;
        $tag = 'A' . str_pad((string) $this->tagCounter, 4, '0', STR_PAD_LEFT);
        fwrite($this->socket, "{$tag} {$cmd}\r\n");

        $lines = [];
        while (!feof($this->socket)) {
            $line = $this->readLine();
            if ($line === '') {
                break;
            }
            $lines[] = $line;
            if (str_starts_with($line, "{$tag} ")) {
                break;
            }
        }
        return $lines;
    }

    private function isOk(array $lines): bool
    {
        if (empty($lines)) {
            return false;
        }
        $last = end($lines);
        return (bool) preg_match('/^A\d+\s+OK/i', trim($last));
    }

    private function parseSearchUids(array $lines): array
    {
        $uids = [];
        foreach ($lines as $line) {
            if (preg_match('/^\*\s+SEARCH\s+(.+)$/i', trim($line), $m)) {
                $parts = preg_split('/\s+/', trim($m[1]));
                foreach ($parts as $p) {
                    if (ctype_digit($p)) {
                        $uids[] = (int) $p;
                    }
                }
            }
        }
        return $uids;
    }

    private function fetchRawMessage(int $uid): ?string
    {
        $this->tagCounter++;
        $tag = 'A' . str_pad((string) $this->tagCounter, 4, '0', STR_PAD_LEFT);
        fwrite($this->socket, "{$tag} UID FETCH {$uid} (BODY.PEEK[])\r\n");

        $raw = null;
        while (!feof($this->socket)) {
            $line = $this->readLine();
            if ($line === '') {
                break;
            }

            if (preg_match('/\{(\d+)\}\r?\n$/', $line, $m)) {
                $size = (int) $m[1];
                $buffer = '';
                while (strlen($buffer) < $size && !feof($this->socket)) {
                    $chunk = fread($this->socket, $size - strlen($buffer));
                    if ($chunk === false || $chunk === '') {
                        break;
                    }
                    $buffer .= $chunk;
                }
                if ($raw === null || strlen($buffer) > strlen($raw)) {
                    $raw = $buffer;
                }
            }

            if (str_starts_with($line, "{$tag} ")) {
                break;
            }
        }

        return $raw;
    }

    private function disconnect(): void
    {
        if ($this->socket) {
            try {
                @fwrite($this->socket, "A9999 LOGOUT\r\n");
            } catch (\Throwable $e) {
            }
            @fclose($this->socket);
            $this->socket = null;
        }
    }

    /**
     * Parse raw RFC 5322 email menjadi header + body text & HTML.
     */
    public function parseRawEmail(string $raw): array
    {
        $raw = str_replace("\r\n", "\n", $raw);
        $parts = explode("\n\n", $raw, 2);
        $headerBlock = $parts[0] ?? '';
        $bodyBlock = $parts[1] ?? '';

        $headers = $this->parseHeaders($headerBlock);

        $fromRaw = $this->decodeMimeHeader($headers['from'] ?? '');
        [$fromName, $fromEmail] = $this->parseAddress($fromRaw);

        $subjek = $this->decodeMimeHeader($headers['subject'] ?? '(Tanpa Subjek)');
        $subjek = mb_substr(trim($subjek) ?: '(Tanpa Subjek)', 0, 250);

        $messageId = trim((string) ($headers['message-id'] ?? '')) ?: null;
        $inReplyTo = trim((string) ($headers['in-reply-to'] ?? '')) ?: null;

        $receivedAt = now();
        if (!empty($headers['date'])) {
            try {
                $receivedAt = Carbon::parse($headers['date'])->timezone('Asia/Jakarta');
            } catch (\Throwable $e) {
                $receivedAt = now();
            }
        }

        $extracted = ['text' => '', 'html' => ''];
        $this->extractBodies($headers, $bodyBlock, $extracted);

        $bodyText = trim($extracted['text']);
        $bodyHtml = trim($extracted['html']);

        if ($bodyText === '' && $bodyHtml !== '') {
            $bodyText = trim(html_entity_decode(strip_tags(preg_replace('/<br\s*\/?>/i', "\n", $bodyHtml)), ENT_QUOTES, 'UTF-8'));
        }

        $snippetSource = preg_replace('/\s+/', ' ', $bodyText ?: strip_tags($bodyHtml));
        $snippet = mb_substr(trim((string) $snippetSource), 0, 180);

        $lowerFrom = strtolower($fromEmail . ' ' . $fromName);
        $lowerSubj = strtolower($subjek);
        $isBounce = str_contains($lowerFrom, 'mailer-daemon')
            || str_contains($lowerFrom, 'postmaster')
            || str_contains($lowerSubj, 'mail delivery')
            || str_contains($lowerSubj, 'undelivered mail')
            || str_contains($lowerSubj, 'delivery status notification')
            || str_contains($lowerSubj, 'failure notice');

        return [
            'message_id' => $messageId ? mb_substr($messageId, 0, 250) : null,
            'in_reply_to' => $inReplyTo ? mb_substr($inReplyTo, 0, 250) : null,
            'from_email' => $fromEmail ?: 'unknown@unknown',
            'from_name' => $fromName ?: null,
            'subjek' => $subjek,
            'snippet' => $snippet,
            'body_text' => $bodyText,
            'body_html' => $bodyHtml !== '' ? $bodyHtml : null,
            'is_bounce' => $isBounce,
            'received_at' => $receivedAt,
        ];
    }

    private function parseHeaders(string $headerBlock): array
    {
        $unfolded = preg_replace("/\n[ \t]+/", ' ', $headerBlock);
        $headers = [];
        foreach (explode("\n", (string) $unfolded) as $line) {
            if (!str_contains($line, ':')) {
                continue;
            }
            [$k, $v] = explode(':', $line, 2);
            $key = strtolower(trim($k));
            $headers[$key] = trim($v);
        }
        return $headers;
    }

    private function decodeMimeHeader(string $value): string
    {
        if (function_exists('mb_decode_mimeheader') && str_contains($value, '=?')) {
            try {
                return mb_decode_mimeheader($value);
            } catch (\Throwable $e) {
            }
        }
        if (function_exists('iconv_mime_decode') && str_contains($value, '=?')) {
            $decoded = @iconv_mime_decode($value, ICONV_MIME_DECODE_CONTINUE_ON_ERROR, 'UTF-8');
            if ($decoded !== false) {
                return $decoded;
            }
        }
        return $value;
    }

    private function parseAddress(string $raw): array
    {
        if (preg_match('/^(.*?)<([^>]+)>/', $raw, $m)) {
            $name = trim($m[1], " \t\"'");
            $email = strtolower(trim($m[2]));
            return [$name, $email];
        }
        $clean = strtolower(trim($raw, " \t<>\"'"));
        return ['', $clean];
    }

    private function extractBodies(array $headers, string $body, array &$out): void
    {
        $contentType = $headers['content-type'] ?? 'text/plain; charset=utf-8';
        $encoding = strtolower(trim($headers['content-transfer-encoding'] ?? ''));

        if (stripos($contentType, 'multipart/') !== false && preg_match('/boundary="?([^";\s]+)"?/i', $contentType, $m)) {
            $boundary = $m[1];
            $segments = explode('--' . $boundary, $body);
            foreach ($segments as $seg) {
                $seg = ltrim($seg, "\n");
                if ($seg === '' || str_starts_with($seg, '--')) {
                    continue;
                }
                $subParts = explode("\n\n", $seg, 2);
                if (count($subParts) < 2) {
                    continue;
                }
                $subHeaders = $this->parseHeaders($subParts[0]);
                $this->extractBodies($subHeaders, rtrim($subParts[1], "\n"), $out);
            }
            return;
        }

        $decoded = $body;
        if ($encoding === 'base64') {
            $tmp = base64_decode($body, true);
            if ($tmp !== false) {
                $decoded = $tmp;
            }
        } elseif ($encoding === 'quoted-printable') {
            $decoded = quoted_printable_decode($body);
        }

        if (preg_match('/charset="?([^";\s]+)"?/i', $contentType, $cm)) {
            $charset = strtoupper(trim($cm[1]));
            if ($charset !== 'UTF-8' && $charset !== 'US-ASCII' && function_exists('mb_convert_encoding')) {
                $converted = @mb_convert_encoding($decoded, 'UTF-8', $charset);
                if ($converted !== false) {
                    $decoded = $converted;
                }
            }
        }

        if (stripos($contentType, 'text/html') !== false && $out['html'] === '') {
            $out['html'] = $decoded;
        } elseif (stripos($contentType, 'text/plain') !== false && $out['text'] === '') {
            $out['text'] = $decoded;
        }
    }
}
