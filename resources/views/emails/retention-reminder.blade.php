<x-mail::message>
# Pengingat Hapus Dokumen Pribadi (UU PDP)

Halo,

Sesuai komitmen retensi data (**{{ $consentLog->retentionLabel() }}**) yang Anda setujui pada **{{ $consentLog->consented_at->timezone('Asia/Jakarta')->format('d M Y') }}** untuk keperluan:

> **{{ $consentLog->purpose_text }}**

Tenggat penyimpanan dokumen pribadi yang Anda unduh melalui **{{ config('datagw.app_name') }}** telah tercapai. Mohon segera hapus salinan dokumen identitas tersebut dari perangkat maupun folder lokal Anda sebagai bentuk kepatuhan terhadap **UU No. 27 Tahun 2022 (UU PDP)**.

Terima kasih atas kerja samanya,<br>
{{ config('datagw.app_name') }}
</x-mail::message>
