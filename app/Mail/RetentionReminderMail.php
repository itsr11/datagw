<?php

namespace App\Mail;

use App\Models\ConsentLog;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RetentionReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public ConsentLog $consentLog)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[' . config('datagw.app_name') . '] Pengingat Hapus Dokumen Pribadi (Komitmen UU PDP)',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.retention-reminder',
        );
    }
}
