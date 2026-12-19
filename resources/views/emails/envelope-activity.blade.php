<x-mail::message>
# Aktivitas Amplop: {{ $shareEnvelope->event_name }}

Halo {{ $shareEnvelope->user->name }},

@if($downloadLog)
Penerima **{{ $consentLog->recipient_email }}** baru saja mengunduh dokumen **{{ $downloadLog->document_label_snapshot }}**.

- **Waktu Unduh:** {{ $downloadLog->downloaded_at->timezone('Asia/Jakarta')->format('d M Y, H:i:s') }} WIB
- **IP Address:** `{{ $downloadLog->ip_address }}`
- **SHA-256 (Ber-Watermark):** `{{ $downloadLog->watermarked_file_sha256 }}`
@else
Penerima **{{ $consentLog->recipient_email }}** telah menyetujui formulir kepatuhan UU PDP.

- **Tujuan:** {{ $consentLog->purpose_text }}
- **Komitmen Retensi:** {{ $consentLog->retentionLabel() }}
- **Payload SHA-256:** `{{ $consentLog->payload_sha256 }}`
@endif

<x-mail::button :url="route('envelopes.show', $shareEnvelope)">
Lihat Log Audit
</x-mail::button>

Terima kasih,<br>
{{ config('datagw.app_name') }}
</x-mail::message>
