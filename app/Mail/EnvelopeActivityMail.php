<?php

namespace App\Mail;

use App\Models\ConsentLog;
use App\Models\DownloadLog;
use App\Models\ShareEnvelope;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EnvelopeActivityMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public ShareEnvelope $shareEnvelope,
        public ConsentLog $consentLog,
        public ?DownloadLog $downloadLog = null,
    ) {
    }

    public function envelope(): Envelope
    {
        $action = $this->downloadLog ? 'Dokumen Diunduh' : 'Persetujuan UU PDP Diterima';

        return new Envelope(
            subject: '[' . config('datagw.app_name') . '] ' . $action . ' — ' . $this->shareEnvelope->event_name,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.envelope-activity',
        );
    }
}
