<x-mail::message>
# Dokumen Aman untuk {{ $shareEnvelope->event_name }}

Halo,

**{{ $shareEnvelope->user->name }}** mengirimkan dokumen pribadi kepada Anda melalui **{{ config('datagw.app_name') }}**.

Anda dapat langsung membuka amplop ini melalui tombol di bawah (berlaku {{ config('datagw.magic_link_expiry_minutes') }} menit, sekali pakai):

<x-mail::button :url="$magicUrl">
Buka Amplop Dokumen
</x-mail::button>

Jika tautan di atas sudah kedaluwarsa, Anda tetap dapat mengakses amplop melalui tautan standar berikut dengan verifikasi Email OTP:
{{ $publicUrl }}

**Masa berlaku amplop:** hingga {{ $shareEnvelope->expires_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB.

Terima kasih,<br>
{{ config('datagw.app_name') }}
</x-mail::message>
