<?php

namespace App\Mail;

use App\Models\ShareEnvelope;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EnvelopeOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public ShareEnvelope $shareEnvelope,
        public string $otpCode,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[' . config('datagw.app_name') . '] Kode OTP Akses Dokumen: ' . $this->otpCode,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.envelope-otp',
        );
    }
}
