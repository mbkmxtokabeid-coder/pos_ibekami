<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class BroadcastMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $emailSubject;
    public string $htmlBody;
    public string $recipientName;
    public string $senderName;
    public array $attachmentFiles;

    public function __construct(
        string $emailSubject,
        string $htmlBody,
        string $recipientName = 'Pelanggan Setia',
        string $senderName = 'Ibekami POS',
        array $attachmentFiles = []
    ) {
        $this->emailSubject = $emailSubject;
        $this->htmlBody = $htmlBody;
        $this->recipientName = $recipientName;
        $this->senderName = $senderName;
        $this->attachmentFiles = $attachmentFiles;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(
                config('mail.from.address', 'info@ibekami.id'),
                config('mail.from.name', 'Ibekami POS')
            ),
            subject: $this->emailSubject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.broadcast',
            with: [
                'emailSubject' => $this->emailSubject,
                'htmlBody' => $this->htmlBody,
                'recipientName' => $this->recipientName,
                'senderName' => $this->senderName,
            ],
        );
    }

    /**
     * Lampirkan file opsional jika tersedia pada storage lokal.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        $list = [];
        foreach ($this->attachmentFiles as $file) {
            $path = $file['path'] ?? null;
            if (!$path || !Storage::disk('local')->exists($path)) {
                continue;
            }
            $att = Attachment::fromStorageDisk('local', $path);
            if (!empty($file['name'])) {
                $att = $att->as($file['name']);
            }
            if (!empty($file['mime'])) {
                $att = $att->withMime($file['mime']);
            }
            $list[] = $att;
        }
        return $list;
    }
}
