<x-layouts.recipient :title="'Tautan Tidak Tersedia'">
    <x-dg.card class="text-center py-10 space-y-3">
        @php
            $message = match ($status) {
                'revoked' => 'Akses amplop ini telah dicabut oleh pemilik data.',
                'expired' => 'Tautan amplop ini telah melewati batas masa berlaku.',
                'exhausted' => 'Kuota unduhan seluruh dokumen dalam amplop ini telah habis.',
                'locked' => 'Tautan ini terkunci otomatis karena terlalu banyak percobaan OTP yang gagal.',
                'magic_expired' => 'Tautan Magic Link dari email sudah digunakan atau kedaluwarsa. Gunakan tautan standar dengan verifikasi Email OTP.',
                'session_expired' => 'Sesi verifikasi Anda telah berakhir. Silakan buka kembali tautan amplop dari WhatsApp/Email.',
                default => 'Tautan amplop tidak ditemukan atau sudah tidak berlaku.',
            };
        @endphp

        <x-dg.badge status="revoked">{{ strtoupper($status) }}</x-dg.badge>
        <h1 class="text-xl font-bold text-slate-900">Amplop Tidak Dapat Diakses</h1>
        <p class="text-sm text-slate-600 max-w-md mx-auto">{{ $message }}</p>
    </x-dg.card>
</x-layouts.recipient>
