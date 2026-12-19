<?php

namespace App\Mail;

use App\Models\ShareEnvelope;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EnvelopeInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public ShareEnvelope $shareEnvelope,
        public string $magicUrl,
        public string $publicUrl,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[' . config('datagw.app_name') . '] Dokumen Aman untuk ' . $this->shareEnvelope->event_name,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.envelope-invitation',
        );
    }
}
