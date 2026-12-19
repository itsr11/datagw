<x-mail::message>
# Kode Verifikasi OTP

Gunakan kode 6 digit berikut untuk membuka amplop dokumen **{{ $shareEnvelope->event_name }}**:

<x-mail::panel>
<div style="text-align:center; font-size:28px; font-weight:700; letter-spacing:8px; font-family:monospace;">
{{ $otpCode }}
</div>
</x-mail::panel>

Kode ini berlaku selama **{{ config('datagw.otp_expiry_minutes') }} menit**. Jangan bagikan kode ini kepada siapa pun.

Terima kasih,<br>
{{ config('datagw.app_name') }}
</x-mail::message>
