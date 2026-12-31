<?php

namespace App\Http\Controllers;

use App\Mail\BroadcastMail;
use App\Models\CustomerEmail;
use App\Models\EmailBroadcast;
use App\Models\EmailBroadcastRecipient;
use App\Models\EmailInboxMessage;
use App\Models\EmailTemplate;
use App\Models\Invoice;
use App\Models\Penjualan;
use App\Services\ActivityLogger;
use App\Services\HostingerImapService;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EmailBroadcastController extends Controller
{
    public function __construct()
    {
        $this->ensureTablesExist();
    }

    /**
     * Pastikan tabel-tabel Email Broadcast tersedia otomatis di server hosting
     * meskipun php artisan migrate belum sempat dijalankan.
     */
    private function ensureTablesExist(): void
    {
        try {
            if (!Schema::hasTable('email_templates')) {
                Schema::create('email_templates', function (Blueprint $table) {
                    $table->id();
                    $table->string('nama_template', 150);
                    $table->string('kategori', 60)->default('Umum');
                    $table->string('subjek', 255);
                    $table->longText('isi_pesan');
                    $table->boolean('is_default')->default(false);
                    $table->unsignedBigInteger('created_by')->nullable();
                    $table->timestamps();
                });

                $now = now();
                DB::table('email_templates')->insert([
                    [
                        'nama_template' => 'Promo Spesial Pelanggan Ibekami',
                        'kategori' => 'Promo',
                        'subjek' => 'Penawaran Spesial dari Ibekami untuk {{nama_customer}}!',
                        'isi_pesan' => '<p>Halo <strong>{{nama_customer}}</strong>,</p><p>Terima kasih telah mempercayakan kebutuhan cetak, akrilik, dan produksi kreatif Anda kepada <strong>Ibekami</strong>.</p><p>Khusus bulan ini, kami menghadirkan <strong>penawaran spesial &amp; diskon menarik</strong> untuk pemesanan produk unggulan kami. Jangan lewatkan kesempatan ini untuk memenuhi kebutuhan bisnis dan instansi Anda dengan kualitas terbaik dan pengerjaan cepat.</p><p>Hubungi tim admin kami untuk informasi katalog terbaru dan penawaran harga khusus.</p><p>Salam hangat,<br><strong>Tim Ibekami</strong></p>',
                        'is_default' => true,
                        'created_by' => null,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    [
                        'nama_template' => 'Pengumuman Layanan & Produk Baru',
                        'kategori' => 'Pengumuman',
                        'subjek' => 'Informasi Terbaru dari Ibekami — {{tanggal}}',
                        'isi_pesan' => '<p>Yth. <strong>{{nama_customer}}</strong>,</p><p>Kami ingin menginformasikan pembaruan layanan terbaru dari <strong>Ibekami</strong> untuk semakin mendukung kebutuhan produksi dan cetak Anda.</p><ul><li>Layanan pengerjaan Express untuk kebutuhan mendesak</li><li>Pilihan material akrilik, UV print, dan laser cutting terbaru</li><li>Dukungan pengiriman langsung ke lokasi Anda</li></ul><p>Jika Anda memiliki pertanyaan atau ingin berkonsultasi mengenai pesanan berikutnya, silakan balas email ini atau hubungi admin kami.</p><p>Hormat kami,<br><strong>Manajemen Ibekami</strong></p>',
                        'is_default' => true,
                        'created_by' => null,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    [
                        'nama_template' => 'Follow Up Pesanan & Kepuasan Pelanggan',
                        'kategori' => 'Follow Up',
                        'subjek' => 'Bagaimana Pengalaman Pesanan Anda di Ibekami, {{nama_customer}}?',
                        'isi_pesan' => '<p>Halo <strong>{{nama_customer}}</strong>,</p><p>Semoga Anda dalam keadaan sehat dan sukses selalu. Kami ingin menanyakan kabar serta memastikan hasil pesanan Anda sebelumnya di <strong>Ibekami</strong> telah sesuai dengan harapan.</p><p>Masukan dan saran dari Anda sangat berarti bagi kami untuk terus meningkatkan kualitas produk dan pelayanan.</p><p>Apabila ada kebutuhan cetak atau produksi lainnya dalam waktu dekat, tim kami siap membantu kapan saja.</p><p>Terima kasih,<br><strong>Customer Care Ibekami</strong></p>',
                        'is_default' => true,
                        'created_by' => null,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    [
                        'nama_template' => 'Ucapan Terima Kasih & Apresiasi',
                        'kategori' => 'Apresiasi',
                        'subjek' => 'Terima Kasih Telah Menjadi Pelanggan Setia Ibekami!',
                        'isi_pesan' => '<p>Halo <strong>{{nama_customer}}</strong>,</p><p>Kami dari seluruh tim <strong>Ibekami — Ikhtiar Berkah</strong> mengucapkan terima kasih sebesar-besarnya atas kepercayaan dan kerja sama yang telah terjalin selama ini.</p><p>Kepercayaan Anda menjadi semangat bagi kami untuk terus menghadirkan produk ekonomi kreatif asli Medan dengan kualitas terbaik.</p><p>Sampai jumpa di pesanan berikutnya!</p><p>Salam hangat,<br><strong>Keluarga Besar Ibekami</strong></p>',
                        'is_default' => true,
                        'created_by' => null,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                ]);
            }

            if (!Schema::hasTable('customer_emails')) {
                Schema::create('customer_emails', function (Blueprint $table) {
                    $table->id();
                    $table->string('customer_key', 255)->unique();
                    $table->string('customer_name', 180);
                    $table->string('perusahaan', 180)->nullable();
                    $table->string('no_telepon', 60)->nullable();
                    $table->string('email', 180)->index();
                    $table->unsignedBigInteger('updated_by')->nullable();
                    $table->timestamps();
                });
            }

            if (!Schema::hasTable('email_broadcasts')) {
                Schema::create('email_broadcasts', function (Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('user_id')->nullable()->index();
                    $table->string('sender_name', 150);
                    $table->unsignedBigInteger('template_id')->nullable();
                    $table->string('template_name', 150)->nullable();
                    $table->string('subjek', 255);
                    $table->longText('isi_pesan');
                    $table->json('attachments')->nullable();
                    $table->unsignedInteger('total_penerima')->default(0);
                    $table->unsignedInteger('total_berhasil')->default(0);
                    $table->unsignedInteger('total_gagal')->default(0);
                    $table->string('status', 30)->default('diproses')->index();
                    $table->timestamp('sent_at')->nullable();
                    $table->timestamps();
                });
            } elseif (!Schema::hasColumn('email_broadcasts', 'attachments')) {
                Schema::table('email_broadcasts', function (Blueprint $table) {
                    $table->json('attachments')->nullable()->after('isi_pesan');
                });
            }

            if (!Schema::hasTable('email_broadcast_recipients')) {
                Schema::create('email_broadcast_recipients', function (Blueprint $table) {
                    $table->id();
                    $table->foreignId('broadcast_id')->constrained('email_broadcasts')->cascadeOnDelete();
                    $table->string('email', 180)->index();
                    $table->string('nama_penerima', 180)->nullable();
                    $table->string('perusahaan', 180)->nullable();
                    $table->string('source', 30)->default('manual');
                    $table->string('status', 20)->default('gagal')->index();
                    $table->text('error_message')->nullable();
                    $table->timestamp('sent_at')->nullable();
                    $table->timestamps();
                });
            }

            if (!Schema::hasTable('email_inbox_messages')) {
                Schema::create('email_inbox_messages', function (Blueprint $table) {
                    $table->id();
                    $table->string('message_uid', 120)->unique();
                    $table->string('message_id', 255)->nullable()->index();
                    $table->string('in_reply_to', 255)->nullable();
                    $table->string('from_email', 180)->index();
                    $table->string('from_name', 180)->nullable();
                    $table->string('subjek', 255);
                    $table->text('snippet')->nullable();
                    $table->longText('body_text')->nullable();
                    $table->longText('body_html')->nullable();
                    $table->boolean('is_read')->default(false)->index();
                    $table->boolean('is_bounce')->default(false)->index();
                    $table->timestamp('received_at')->nullable()->index();
                    $table->timestamps();
                });
            }
        } catch (\Throwable $e) {
            Log::error('EmailBroadcast ensureTablesExist failed: ' . $e->getMessage());
        }
    }
    /**
     * Halaman utama menu Email Broadcast.
     */
    public function index(Request $request)
    {
        $invoices = Invoice::orderBy('nama_invoice')->get();
        $templates = EmailTemplate::orderByDesc('is_default')
            ->orderBy('nama_template')
            ->get();

        $broadcasts = EmailBroadcast::orderByDesc('created_at')
            ->limit(100)
            ->get();

        $inboxMessages = EmailInboxMessage::orderByDesc('received_at')
            ->orderByDesc('id')
            ->limit(100)
            ->get();

        $customers = $this->getMergedSystemCustomers();

        $stats = [
            'total_broadcasts' => EmailBroadcast::count(),
            'total_berhasil' => (int) EmailBroadcast::sum('total_berhasil'),
            'total_gagal' => (int) EmailBroadcast::sum('total_gagal'),
            'total_customers' => count($customers),
            'customers_with_email' => collect($customers)->filter(fn ($c) => !empty($c['email']))->count(),
            'inbox_total' => EmailInboxMessage::count(),
            'inbox_unread' => EmailInboxMessage::where('is_read', false)->count(),
        ];

        $mailConfig = [
            'mailer' => config('mail.default', 'smtp'),
            'host' => config('mail.mailers.smtp.host', ''),
            'port' => config('mail.mailers.smtp.port', ''),
            'from_address' => config('mail.from.address', ''),
            'from_name' => config('mail.from.name', config('app.name', 'Ibekami POS')),
        ];

        $activeTab = $request->query('tab', 'inbox');
        if ($activeTab === 'history') {
            $activeTab = 'inbox';
        }
        if (!in_array($activeTab, ['inbox', 'compose', 'templates'], true)) {
            $activeTab = 'inbox';
        }

        return view('pages.email-broadcast.index', compact(
            'invoices',
            'templates',
            'broadcasts',
            'inboxMessages',
            'customers',
            'stats',
            'mailConfig',
            'activeTab'
        ));
    }

    /**
     * Ambil daftar customer sistem (JSON) untuk filter/refresh dinamis.
     */
    public function customers(Request $request)
    {
        $invoiceId = $request->query('invoice');
        $search = trim((string) $request->query('search', ''));
        $onlyWithEmail = filter_var($request->query('only_with_email', false), FILTER_VALIDATE_BOOLEAN);

        $customers = $this->getMergedSystemCustomers($invoiceId ? (int) $invoiceId : null);

        if ($onlyWithEmail) {
            $customers = array_values(array_filter($customers, fn ($c) => !empty($c['email'])));
        }

        if ($search !== '') {
            $q = mb_strtolower($search);
            $customers = array_values(array_filter($customers, function ($c) use ($q) {
                return str_contains(mb_strtolower($c['customer']), $q)
                    || str_contains(mb_strtolower($c['perusahaan'] ?? ''), $q)
                    || str_contains(mb_strtolower($c['no_telepon'] ?? ''), $q)
                    || str_contains(mb_strtolower($c['email'] ?? ''), $q);
            }));
        }

        return response()->json([
            'success' => true,
            'total' => count($customers),
            'with_email' => collect($customers)->filter(fn ($c) => !empty($c['email']))->count(),
            'data' => $customers,
        ]);
    }

    /**
     * Simpan atau perbarui alamat email milik customer dari sistem POS.
     */
    public function saveCustomerEmail(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:180',
            'perusahaan' => 'nullable|string|max:180',
            'no_telepon' => 'nullable|string|max:60',
            'email' => 'required|email:rfc|max:180',
        ], [
            'customer_name.required' => 'Nama customer wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        $key = CustomerEmail::makeKey($validated['customer_name'], $validated['no_telepon'] ?? '');

        $record = CustomerEmail::updateOrCreate(
            ['customer_key' => $key],
            [
                'customer_name' => trim($validated['customer_name']),
                'perusahaan' => trim((string) ($validated['perusahaan'] ?? '')) ?: null,
                'no_telepon' => trim((string) ($validated['no_telepon'] ?? '')) ?: null,
                'email' => strtolower(trim($validated['email'])),
                'updated_by' => Auth::id(),
            ]
        );

        // Sinkronkan juga ke kolom penjualan.email bila tersedia
        if (Schema::hasColumn('penjualan', 'email')) {
            $syncQuery = Penjualan::where('customer', $record->customer_name);
            if (!empty($record->no_telepon)) {
                $syncQuery->where('no_telepon', $record->no_telepon);
            }
            $syncQuery->update(['email' => $record->email]);
        }

        ActivityLogger::log(
            'email_broadcast',
            'update_customer_email',
            'Menyimpan email customer ' . $record->customer_name . ' (' . $record->email . ')',
            $record,
            null,
            ['customer_name' => $record->customer_name, 'email' => $record->email]
        );

        return response()->json([
            'success' => true,
            'message' => 'Email customer berhasil disimpan.',
            'data' => [
                'customer_key' => $record->customer_key,
                'customer' => $record->customer_name,
                'perusahaan' => $record->perusahaan ?? '-',
                'no_telepon' => $record->no_telepon ?? '-',
                'email' => $record->email,
            ],
        ]);
    }

    /**
     * Render preview email HTML persis seperti yang akan diterima customer.
     */
    public function preview(Request $request)
    {
        $validated = $request->validate([
            'subjek' => 'nullable|string|max:255',
            'isi_pesan' => 'nullable|string',
            'sample_name' => 'nullable|string|max:180',
            'sample_perusahaan' => 'nullable|string|max:180',
        ]);

        $sampleName = trim((string) ($validated['sample_name'] ?? '')) ?: 'Budi Santoso';
        $samplePerusahaan = trim((string) ($validated['sample_perusahaan'] ?? '')) ?: 'PT Contoh Mitra Ibekami';
        $rawSubject = trim((string) ($validated['subjek'] ?? '')) ?: '(Tanpa Subjek)';
        $rawBody = trim((string) ($validated['isi_pesan'] ?? '')) ?: '<p>Belum ada isi pesan.</p>';

        $renderedSubject = $this->replaceVariables($rawSubject, $sampleName, $samplePerusahaan);
        $renderedBody = $this->replaceVariables($this->sanitizeHtml($rawBody), $sampleName, $samplePerusahaan);
        $senderName = Auth::user()->nama ?? config('mail.from.name', 'Ibekami POS');

        $html = view('emails.broadcast', [
            'emailSubject' => $renderedSubject,
            'htmlBody' => $renderedBody,
            'recipientName' => $sampleName,
            'senderName' => $senderName,
        ])->render();

        return response()->json([
            'success' => true,
            'subject' => $renderedSubject,
            'html' => $html,
        ]);
    }

    /**
     * Kirim email broadcast secara massal dan catat status per penerima.
     */
    public function send(Request $request)
    {
        // Mendukung pengiriman JSON maupun multipart/form-data (dengan lampiran file opsional)
        if ($request->has('recipients') && is_string($request->input('recipients'))) {
            $decodedRecipients = json_decode($request->input('recipients'), true);
            if (is_array($decodedRecipients)) {
                $request->merge(['recipients' => $decodedRecipients]);
            }
        }

        $validated = $request->validate([
            'subjek' => 'required|string|max:255',
            'isi_pesan' => 'required|string',
            'template_id' => 'nullable|integer|exists:email_templates,id',
            'recipients' => 'required|array|min:1',
            'recipients.*.email' => 'required|email:rfc|max:180',
            'recipients.*.nama' => 'nullable|string|max:180',
            'recipients.*.perusahaan' => 'nullable|string|max:180',
            'recipients.*.source' => 'nullable|in:customer,manual',
            'attachments' => 'nullable|array|max:5',
            'attachments.*' => 'file|max:10240|mimes:pdf,jpg,jpeg,png,webp,gif,doc,docx,xls,xlsx,csv,ppt,pptx,txt,zip',
        ], [
            'subjek.required' => 'Subjek email wajib diisi.',
            'isi_pesan.required' => 'Isi pesan email wajib diisi.',
            'recipients.required' => 'Minimal harus ada 1 penerima email.',
            'recipients.min' => 'Minimal harus ada 1 penerima email.',
            'recipients.*.email.email' => 'Terdapat alamat email penerima yang tidak valid.',
            'attachments.max' => 'Maksimal 5 file lampiran dalam sekali broadcast.',
            'attachments.*.max' => 'Ukuran setiap file lampiran maksimal 10 MB.',
            'attachments.*.mimes' => 'Format file tidak didukung. Gunakan PDF, gambar (JPG/PNG/WEBP/GIF), Word, Excel, PowerPoint, TXT, atau ZIP.',
        ]);

        // Deduplikasi penerima berdasarkan email (case-insensitive)
        $uniqueRecipients = [];
        foreach ($validated['recipients'] as $item) {
            $email = strtolower(trim($item['email']));
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                continue;
            }
            if (!isset($uniqueRecipients[$email])) {
                $uniqueRecipients[$email] = [
                    'email' => $email,
                    'nama' => trim((string) ($item['nama'] ?? '')) ?: null,
                    'perusahaan' => trim((string) ($item['perusahaan'] ?? '')) ?: null,
                    'source' => ($item['source'] ?? 'manual') === 'customer' ? 'customer' : 'manual',
                ];
            }
        }

        if (empty($uniqueRecipients)) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada alamat email penerima yang valid.',
            ], 422);
        }

        $sanitizedBody = $this->sanitizeHtml($validated['isi_pesan']);
        if (trim(strip_tags($sanitizedBody)) === '') {
            return response()->json([
                'success' => false,
                'message' => 'Isi pesan email tidak boleh kosong.',
            ], 422);
        }

        // Simpan lampiran opsional jika ada
        $storedAttachments = [];
        if ($request->hasFile('attachments')) {
            $subDir = 'email-broadcast-attachments/' . date('Y/m');
            foreach ($request->file('attachments') as $uploadedFile) {
                if (!$uploadedFile || !$uploadedFile->isValid()) {
                    continue;
                }
                $originalName = $uploadedFile->getClientOriginalName();
                $mimeType = $uploadedFile->getMimeType() ?: 'application/octet-stream';
                $fileSize = (int) $uploadedFile->getSize();
                $safeBase = Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) ?: 'lampiran';
                $ext = strtolower($uploadedFile->getClientOriginalExtension());
                $storedName = $safeBase . '_' . Str::random(8) . ($ext ? '.' . $ext : '');
                $path = $uploadedFile->storeAs($subDir, $storedName, 'local');

                $storedAttachments[] = [
                    'name' => $originalName,
                    'path' => $path,
                    'mime' => $mimeType,
                    'size' => $fileSize,
                ];
            }
        }

        $template = !empty($validated['template_id'])
            ? EmailTemplate::find($validated['template_id'])
            : null;

        $senderName = Auth::user()->nama ?? config('mail.from.name', 'Ibekami POS');

        $broadcast = EmailBroadcast::create([
            'user_id' => Auth::id(),
            'sender_name' => $senderName,
            'template_id' => $template?->id,
            'template_name' => $template?->nama_template,
            'subjek' => trim($validated['subjek']),
            'isi_pesan' => $sanitizedBody,
            'attachments' => !empty($storedAttachments) ? $storedAttachments : null,
            'total_penerima' => count($uniqueRecipients),
            'total_berhasil' => 0,
            'total_gagal' => 0,
            'status' => 'diproses',
            'sent_at' => now(),
        ]);

        // Perpanjang batas waktu eksekusi PHP untuk pengiriman massal
        if (function_exists('set_time_limit')) {
            @set_time_limit(180);
        }

        $successCount = 0;
        $failedCount = 0;
        $recipientResults = [];
        $failedItems = [];
        $isMailFake = Mail::getFacadeRoot() instanceof \Illuminate\Support\Testing\Fakes\MailFake;
        $isRealSmtp = !$isMailFake && !in_array(strtolower((string) config('mail.default')), ['log', 'array'], true);

        foreach ($uniqueRecipients as $recipient) {
            $displayName = $recipient['nama'] ?: 'Pelanggan Setia';
            $companyName = ($recipient['perusahaan'] && $recipient['perusahaan'] !== '-') ? $recipient['perusahaan'] : '';

            $personalSubject = $this->replaceVariables($broadcast->subjek, $displayName, $companyName);
            $personalBody = $this->replaceVariables($sanitizedBody, $displayName, $companyName);

            $status = 'berhasil';
            $errorMessage = null;

            // Cek validitas domain/MX email sebelum dikirim via SMTP nyata
            $domainError = $isRealSmtp ? $this->validateRecipientDomain($recipient['email']) : null;
            if ($domainError !== null) {
                $status = 'gagal';
                $errorMessage = $domainError;
                $failedCount++;
            } else {
                try {
                    $sentMessage = Mail::to($recipient['email'])->send(new BroadcastMail(
                        $personalSubject,
                        $personalBody,
                        $displayName,
                        $senderName,
                        $storedAttachments
                    ));

                    if ($sentMessage === null && $isRealSmtp) {
                        $status = 'gagal';
                        $errorMessage = 'Server SMTP tidak mengembalikan konfirmasi penerimaan email.';
                        $failedCount++;
                    } else {
                        $successCount++;
                    }
                } catch (\Throwable $e) {
                    $status = 'gagal';
                    $errorMessage = $this->formatSmtpError($e);
                    $failedCount++;
                    Log::warning('EmailBroadcast send failed', [
                        'broadcast_id' => $broadcast->id,
                        'email' => $recipient['email'],
                        'error' => $e->getMessage(),
                    ]);
                }
            }

            $recRow = EmailBroadcastRecipient::create([
                'broadcast_id' => $broadcast->id,
                'email' => $recipient['email'],
                'nama_penerima' => $recipient['nama'],
                'perusahaan' => $recipient['perusahaan'],
                'source' => $recipient['source'],
                'status' => $status,
                'error_message' => $errorMessage,
                'sent_at' => now(),
            ]);

            $recipientResults[] = [
                'email' => $recRow->email,
                'nama_penerima' => $recRow->nama_penerima,
                'status' => $recRow->status,
                'error_message' => $recRow->error_message,
            ];

            if ($status === 'gagal') {
                $failedItems[] = [
                    'email' => $recRow->email,
                    'error' => $errorMessage,
                ];
            }
        }

        $finalStatus = $failedCount === 0
            ? 'berhasil'
            : ($successCount === 0 ? 'gagal' : 'sebagian_gagal');

        $broadcast->update([
            'total_berhasil' => $successCount,
            'total_gagal' => $failedCount,
            'status' => $finalStatus,
            'sent_at' => now(),
        ]);

        ActivityLogger::log(
            'email_broadcast',
            'send',
            "Mengirim Email Broadcast \"{$broadcast->subjek}\" ke {$broadcast->total_penerima} penerima (Berhasil: {$successCount}, Gagal: {$failedCount})",
            $broadcast,
            null,
            [
                'subjek' => $broadcast->subjek,
                'total_penerima' => $broadcast->total_penerima,
                'total_berhasil' => $successCount,
                'total_gagal' => $failedCount,
                'status' => $finalStatus,
            ],
            $failedCount > 0 ? 'warning' : 'info',
            $broadcast->subjek
        );

        $summaryMsg = match ($finalStatus) {
            'berhasil' => $isRealSmtp
                ? "Semua {$successCount} email berhasil diterima server SMTP. Pengiriman ke inbox penerima biasanya memerlukan 1–3 menit."
                : "Mode simulasi (" . strtoupper((string) config('mail.default')) . "): {$successCount} email dicatat di log (tidak dikirim ke inbox asli).",
            'sebagian_gagal' => "{$successCount} email berhasil dikirim, {$failedCount} email gagal terkirim.",
            default => "Pengiriman gagal ke semua {$failedCount} penerima.",
        };

        return response()->json([
            'success' => true,
            'status' => $finalStatus,
            'is_simulation' => !$isRealSmtp,
            'message' => $summaryMsg,
            'broadcast' => $broadcast->fresh(),
            'results' => $recipientResults,
            'failed_items' => $failedItems,
        ]);
    }

    /**
     * Detail riwayat broadcast beserta status per penerima.
     */
    public function showHistory($id)
    {
        $broadcast = EmailBroadcast::with(['recipients' => function ($q) {
            $q->orderByRaw("CASE WHEN status = 'gagal' THEN 0 ELSE 1 END")
              ->orderBy('id');
        }])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $broadcast->id,
                'subjek' => $broadcast->subjek,
                'isi_pesan' => $broadcast->isi_pesan,
                'attachments' => collect($broadcast->attachments ?? [])->map(fn ($f) => [
                    'name' => $f['name'] ?? 'Lampiran',
                    'size' => (int) ($f['size'] ?? 0),
                ])->values(),
                'sender_name' => $broadcast->sender_name,
                'template_name' => $broadcast->template_name,
                'total_penerima' => $broadcast->total_penerima,
                'total_berhasil' => $broadcast->total_berhasil,
                'total_gagal' => $broadcast->total_gagal,
                'status' => $broadcast->status,
                'sent_at_formatted' => $broadcast->sent_at
                    ? $broadcast->sent_at->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB'
                    : '-',
                'recipients' => $broadcast->recipients->map(fn ($r) => [
                    'id' => $r->id,
                    'email' => $r->email,
                    'nama_penerima' => $r->nama_penerima ?: '-',
                    'perusahaan' => $r->perusahaan ?: '-',
                    'source' => $r->source,
                    'status' => $r->status,
                    'error_message' => $r->error_message,
                    'sent_at_formatted' => $r->sent_at
                        ? $r->sent_at->timezone('Asia/Jakarta')->format('d M Y, H:i:s')
                        : '-',
                ]),
            ],
        ]);
    }

    /**
     * Kirim ulang khusus penerima yang berstatus gagal pada suatu riwayat broadcast.
     */
    public function retryFailed($id)
    {
        $broadcast = EmailBroadcast::with('recipients')->findOrFail($id);
        $failedRecipients = $broadcast->recipients->where('status', 'gagal');

        if ($failedRecipients->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada penerima yang gagal pada broadcast ini.',
            ], 422);
        }

        if (function_exists('set_time_limit')) {
            @set_time_limit(180);
        }

        $retriedSuccess = 0;
        $retriedFailed = 0;
        $isMailFake = Mail::getFacadeRoot() instanceof \Illuminate\Support\Testing\Fakes\MailFake;
        $isRealSmtp = !$isMailFake && !in_array(strtolower((string) config('mail.default')), ['log', 'array'], true);

        foreach ($failedRecipients as $recipient) {
            $displayName = $recipient->nama_penerima ?: 'Pelanggan Setia';
            $companyName = ($recipient->perusahaan && $recipient->perusahaan !== '-') ? $recipient->perusahaan : '';

            $personalSubject = $this->replaceVariables($broadcast->subjek, $displayName, $companyName);
            $personalBody = $this->replaceVariables($broadcast->isi_pesan, $displayName, $companyName);

            $domainError = $isRealSmtp ? $this->validateRecipientDomain($recipient->email) : null;
            if ($domainError !== null) {
                $recipient->update([
                    'status' => 'gagal',
                    'error_message' => $domainError,
                    'sent_at' => now(),
                ]);
                $retriedFailed++;
                continue;
            }

            try {
                Mail::to($recipient->email)->send(new BroadcastMail(
                    $personalSubject,
                    $personalBody,
                    $displayName,
                    $broadcast->sender_name,
                    $broadcast->attachments ?? []
                ));

                $recipient->update([
                    'status' => 'berhasil',
                    'error_message' => null,
                    'sent_at' => now(),
                ]);
                $retriedSuccess++;
            } catch (\Throwable $e) {
                $recipient->update([
                    'status' => 'gagal',
                    'error_message' => $this->formatSmtpError($e),
                    'sent_at' => now(),
                ]);
                $retriedFailed++;
            }
        }

        $totalSuccess = $broadcast->recipients()->where('status', 'berhasil')->count();
        $totalFailed = $broadcast->recipients()->where('status', 'gagal')->count();
        $finalStatus = $totalFailed === 0
            ? 'berhasil'
            : ($totalSuccess === 0 ? 'gagal' : 'sebagian_gagal');

        $broadcast->update([
            'total_berhasil' => $totalSuccess,
            'total_gagal' => $totalFailed,
            'status' => $finalStatus,
        ]);

        ActivityLogger::log(
            'email_broadcast',
            'retry',
            "Mengirim ulang penerima gagal untuk Broadcast \"{$broadcast->subjek}\" (Berhasil: {$retriedSuccess}, Masih Gagal: {$retriedFailed})",
            $broadcast,
            null,
            ['retried_success' => $retriedSuccess, 'retried_failed' => $retriedFailed]
        );

        return response()->json([
            'success' => true,
            'message' => "Kirim ulang selesai: {$retriedSuccess} berhasil, {$retriedFailed} masih gagal.",
            'broadcast' => $broadcast->fresh(),
        ]);
    }

    /**
     * Hapus riwayat broadcast.
     */
    public function destroyHistory($id)
    {
        $broadcast = EmailBroadcast::findOrFail($id);
        $subject = $broadcast->subjek;

        foreach ($broadcast->attachments ?? [] as $file) {
            if (!empty($file['path']) && Storage::disk('local')->exists($file['path'])) {
                Storage::disk('local')->delete($file['path']);
            }
        }

        $broadcast->delete();

        ActivityLogger::log(
            'email_broadcast',
            'delete_history',
            "Menghapus riwayat Email Broadcast \"{$subject}\"",
            null,
            ['subjek' => $subject]
        );

        return response()->json([
            'success' => true,
            'message' => 'Riwayat broadcast berhasil dihapus.',
        ]);
    }

    /**
     * Tambah template email baru.
     */
    public function storeTemplate(Request $request)
    {
        $validated = $request->validate([
            'nama_template' => 'required|string|max:150',
            'kategori' => 'required|string|max:60',
            'subjek' => 'required|string|max:255',
            'isi_pesan' => 'required|string',
        ], [
            'nama_template.required' => 'Nama template wajib diisi.',
            'subjek.required' => 'Subjek template wajib diisi.',
            'isi_pesan.required' => 'Isi pesan template wajib diisi.',
        ]);

        $template = EmailTemplate::create([
            'nama_template' => trim($validated['nama_template']),
            'kategori' => trim($validated['kategori']),
            'subjek' => trim($validated['subjek']),
            'isi_pesan' => $this->sanitizeHtml($validated['isi_pesan']),
            'is_default' => false,
            'created_by' => Auth::id(),
        ]);

        ActivityLogger::log(
            'email_broadcast',
            'create_template',
            "Menambahkan template email \"{$template->nama_template}\"",
            $template
        );

        return response()->json([
            'success' => true,
            'message' => 'Template email berhasil ditambahkan.',
            'data' => $template,
        ]);
    }

    /**
     * Perbarui template email.
     */
    public function updateTemplate(Request $request, $id)
    {
        $template = EmailTemplate::findOrFail($id);

        $validated = $request->validate([
            'nama_template' => 'required|string|max:150',
            'kategori' => 'required|string|max:60',
            'subjek' => 'required|string|max:255',
            'isi_pesan' => 'required|string',
        ]);

        $template->update([
            'nama_template' => trim($validated['nama_template']),
            'kategori' => trim($validated['kategori']),
            'subjek' => trim($validated['subjek']),
            'isi_pesan' => $this->sanitizeHtml($validated['isi_pesan']),
        ]);

        ActivityLogger::log(
            'email_broadcast',
            'update_template',
            "Memperbarui template email \"{$template->nama_template}\"",
            $template
        );

        return response()->json([
            'success' => true,
            'message' => 'Template email berhasil diperbarui.',
            'data' => $template->fresh(),
        ]);
    }

    /**
     * Hapus template email.
     */
    public function destroyTemplate($id)
    {
        $template = EmailTemplate::findOrFail($id);
        $name = $template->nama_template;
        $template->delete();

        ActivityLogger::log(
            'email_broadcast',
            'delete_template',
            "Menghapus template email \"{$name}\""
        );

        return response()->json([
            'success' => true,
            'message' => 'Template email berhasil dihapus.',
        ]);
    }

    /**
     * Ambil daftar customer unik dari tabel penjualan dan gabungkan dengan email yang tersimpan.
     */
    private function getMergedSystemCustomers(?int $invoiceId = null): array
    {
        $hasPenjualanEmail = Schema::hasColumn('penjualan', 'email');

        $selectCols = ['customer', 'perusahaan', 'no_telepon', 'invoice'];
        if ($hasPenjualanEmail) {
            $selectCols[] = DB::raw("MAX(NULLIF(TRIM(email), '')) as penjualan_email");
        }

        $query = Penjualan::select($selectCols)
            ->whereNotNull('customer')
            ->where('customer', '!=', '');

        if ($invoiceId) {
            $query->where('invoice', $invoiceId);
        }

        $rows = $query->groupBy('customer', 'perusahaan', 'no_telepon', 'invoice')
            ->orderBy('customer')
            ->get();

        $savedEmails = CustomerEmail::all()->keyBy('customer_key');
        $invoiceNames = Invoice::pluck('nama_invoice', 'id');

        $merged = [];
        foreach ($rows as $row) {
            $key = CustomerEmail::makeKey($row->customer, $row->no_telepon);
            if (!isset($merged[$key])) {
                $saved = $savedEmails->get($key);
                $penjualanEmail = $hasPenjualanEmail ? trim((string) ($row->penjualan_email ?? '')) : '';
                if (preg_match('/^[\-\s]+$/', $penjualanEmail)) {
                    $penjualanEmail = '';
                }
                $resolvedEmail = $saved ? $saved->email : ($penjualanEmail !== '' ? $penjualanEmail : null);

                $merged[$key] = [
                    'customer_key' => $key,
                    'customer' => trim((string) $row->customer),
                    'perusahaan' => trim((string) ($row->perusahaan ?? '')) ?: '-',
                    'no_telepon' => trim((string) ($row->no_telepon ?? '')) ?: '-',
                    'invoice_id' => $row->invoice,
                    'kategori_invoice' => $invoiceNames[$row->invoice] ?? '-',
                    'email' => $resolvedEmail,
                ];
            }
        }

        return array_values($merged);
    }

    /**
     * Sinkronisasi email balasan/masuk dari IMAP (Hostinger) ke Inbox POS.
     */
    public function syncInbox(HostingerImapService $imap)
    {
        $result = $imap->syncInbox(30);

        $messages = EmailInboxMessage::orderByDesc('received_at')
            ->orderByDesc('id')
            ->limit(100)
            ->get();

        return response()->json([
            'success' => $result['success'],
            'synced' => $result['synced'],
            'message' => $result['message'],
            'unread_count' => EmailInboxMessage::where('is_read', false)->count(),
            'messages' => $messages,
        ]);
    }

    /**
     * Baca isi lengkap pesan masuk dari Inbox (sekaligus tandai sudah dibaca).
     */
    public function showInboxMessage($id)
    {
        $msg = EmailInboxMessage::findOrFail($id);
        if (!$msg->is_read) {
            $msg->update(['is_read' => true]);
        }

        return response()->json([
            'success' => true,
            'unread_count' => EmailInboxMessage::where('is_read', false)->count(),
            'data' => [
                'id' => $msg->id,
                'from_name' => $msg->from_name ?: $msg->from_email,
                'from_email' => $msg->from_email,
                'subjek' => $msg->subjek,
                'body_text' => $msg->body_text ?: '',
                'body_html' => $msg->body_html ? $this->sanitizeHtml($msg->body_html) : null,
                'is_bounce' => (bool) $msg->is_bounce,
                'received_at_formatted' => $msg->received_at
                    ? $msg->received_at->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB'
                    : '-',
            ],
        ]);
    }

    /**
     * Hapus pesan masuk dari daftar Inbox POS.
     */
    public function destroyInboxMessage($id)
    {
        $msg = EmailInboxMessage::findOrFail($id);
        $msg->delete();

        return response()->json([
            'success' => true,
            'unread_count' => EmailInboxMessage::where('is_read', false)->count(),
            'message' => 'Pesan masuk berhasil dihapus dari Inbox POS.',
        ]);
    }

    /**
     * Uji koneksi ke server SMTP yang aktif di .env tanpa mengirim email.
     */
    public function testSmtp()
    {
        $mailer = strtolower((string) config('mail.default', 'smtp'));
        if (in_array($mailer, ['log', 'array'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Saat ini sistem masih menggunakan mode simulasi (' . strtoupper($mailer) . '). Ubah MAIL_MAILER=smtp pada .env untuk pengiriman nyata.',
            ]);
        }

        $host = (string) config('mail.mailers.smtp.host', '');
        $port = (int) config('mail.mailers.smtp.port', 587);
        $encryption = strtolower((string) config('mail.mailers.smtp.encryption', ''));

        if ($host === '') {
            return response()->json([
                'success' => false,
                'message' => 'MAIL_HOST belum dikonfigurasi pada file .env.',
            ]);
        }

        try {
            $scheme = $encryption === 'ssl' ? 'ssl://' : 'tcp://';
            $errno = 0;
            $errstr = '';
            $socket = @stream_socket_client("{$scheme}{$host}:{$port}", $errno, $errstr, 8);
            if (!$socket) {
                return response()->json([
                    'success' => false,
                    'message' => "Tidak dapat terhubung ke {$host}:{$port} ({$errstr}). Periksa MAIL_HOST, MAIL_PORT, dan MAIL_ENCRYPTION di .env.",
                ]);
            }
            $banner = trim((string) fgets($socket, 512));
            fclose($socket);

            return response()->json([
                'success' => true,
                'message' => "Koneksi ke server SMTP {$host}:{$port} berhasil! (" . mb_substr($banner, 0, 120) . ")",
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menguji koneksi SMTP: ' . $this->formatSmtpError($e),
            ]);
        }
    }

    /**
     * Validasi apakah domain penerima valid dan memiliki MX/A record.
     */
    private function validateRecipientDomain(string $email): ?string
    {
        $parts = explode('@', strtolower(trim($email)));
        if (count($parts) !== 2 || empty($parts[1])) {
            return 'Format alamat email tidak valid.';
        }

        $domain = $parts[1];

        // Deteksi typo domain umum sebelum dikirim ke SMTP
        $commonTypos = [
            'gamil.com' => 'gmail.com',
            'gmial.com' => 'gmail.com',
            'gmal.com' => 'gmail.com',
            'gmaill.com' => 'gmail.com',
            'gmail.co' => 'gmail.com',
            'gmail.con' => 'gmail.com',
            'yahooo.com' => 'yahoo.com',
            'yaho.com' => 'yahoo.com',
            'hotmial.com' => 'hotmail.com',
            'outlok.com' => 'outlook.com',
        ];
        if (isset($commonTypos[$domain])) {
            return "Domain \"{$domain}\" kemungkinan salah ketik (maksud Anda {$commonTypos[$domain]}?). Email dibatalkan.";
        }

        if (function_exists('checkdnsrr') && @checkdnsrr('gmail.com', 'MX')) {
            $hasMx = @checkdnsrr($domain, 'MX');
            $hasA = !$hasMx ? @checkdnsrr($domain, 'A') : true;
            if (!$hasMx && !$hasA) {
                return "Domain \"{$domain}\" tidak ditemukan atau tidak memiliki server email (MX Record). Periksa kembali alamat email penerima.";
            }
        }

        return null;
    }

    /**
     * Terjemahkan pesan error SMTP teknis menjadi pesan yang mudah dipahami.
     */
    private function formatSmtpError(\Throwable $e): string
    {
        $raw = trim($e->getMessage());
        $lower = strtolower($raw);

        if (str_contains($lower, '535') || str_contains($lower, 'authentication failed') || str_contains($lower, 'username and password not accepted')) {
            return 'Autentikasi SMTP ditolak (535): Username atau password email pengirim salah. Periksa MAIL_USERNAME & MAIL_PASSWORD di .env.';
        }
        if (str_contains($lower, '550') || str_contains($lower, 'user unknown') || str_contains($lower, 'does not exist') || str_contains($lower, 'mailbox unavailable')) {
            return 'Alamat email penerima ditolak/tidak ditemukan oleh server tujuan (550).';
        }
        if (str_contains($lower, '421') || str_contains($lower, '450') || str_contains($lower, 'rate limit') || str_contains($lower, 'too many')) {
            return 'Batas pengiriman sementara tercapai (421/450). Tunggu beberapa menit lalu gunakan tombol Kirim Ulang.';
        }
        if (str_contains($lower, 'getaddrinfo') || str_contains($lower, 'connection could not be established') || str_contains($lower, 'timed out')) {
            return 'Gagal terhubung ke server SMTP (' . config('mail.mailers.smtp.host') . ':' . config('mail.mailers.smtp.port') . '). Periksa koneksi & pengaturan SMTP di .env.';
        }

        return mb_substr($raw, 0, 500);
    }

    /**
     * Ganti placeholder dinamis seperti {{nama_customer}}, {{perusahaan}}, {{tanggal}}.
     */
    private function replaceVariables(string $text, string $customerName, string $perusahaan): string
    {
        Carbon::setLocale('id');
        $tanggal = Carbon::now('Asia/Jakarta')->translatedFormat('d F Y');

        return str_replace(
            ['{{nama_customer}}', '{{perusahaan}}', '{{tanggal}}'],
            [$customerName, $perusahaan, $tanggal],
            $text
        );
    }

    /**
     * Sanitasi HTML agar aman namun tetap mendukung format teks email yang rapi.
     */
    private function sanitizeHtml(string $html): string
    {
        // Hapus tag berbahaya beserta isinya
        $clean = preg_replace('/<(script|style|iframe|object|embed|form)[^>]*>.*?<\/\1>/is', '', $html);
        // Izinkan tag format dasar email
        $allowedTags = '<p><br><strong><b><em><i><u><ul><ol><li><a><h1><h2><h3><h4><blockquote><hr><span><div>';
        $clean = strip_tags((string) $clean, $allowedTags);
        // Hapus event handler inline (onclick, onerror, dll.) dan javascript: URI
        $clean = preg_replace('/\son[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean);
        $clean = preg_replace('/(href|src)\s*=\s*(["\']?)\s*javascript:[^"\'>\s]*/i', '$1=$2#', $clean);

        return trim((string) $clean);
    }
}
