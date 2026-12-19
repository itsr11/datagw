<x-layouts.recipient :title="'Verifikasi Akses Dokumen'">
    <x-dg.card class="space-y-6">
        <div class="space-y-1.5">
            <x-dg.badge status="active">TERKUNCI EMAIL OTP</x-dg.badge>
            <h1 class="text-xl font-bold text-slate-900 pt-1">{{ $envelope->event_name }}</h1>
            <p class="text-sm text-slate-500">
                Masukkan alamat email Anda yang didaftarkan pengirim untuk menerima kode OTP 6 digit (tanpa perlu membuat akun).
            </p>
        </div>

        {{-- Step 1: Request OTP --}}
        <form method="POST" action="{{ route('recipient.request-otp', ['token' => $token]) }}" class="space-y-3">
            @csrf
            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Email Penerima</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    placeholder="nama@instansi.go.id"
                    required
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-mono text-slate-900 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none"
                >
            </div>
            <x-dg.button type="submit" variant="{{ $otpSent ? 'secondary' : 'dark' }}" class="w-full">
                {{ $otpSent ? 'Kirim Ulang Kode OTP' : 'Kirim Kode OTP ke Email' }}
            </x-dg.button>
        </form>

        {{-- Step 2: Verify OTP --}}
        @if($otpSent)
            <div class="pt-5 border-t border-slate-200 space-y-4">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Masukkan Kode OTP 6 Digit</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Kode berlaku {{ config('datagw.otp_expiry_minutes') }} menit. Anda bisa langsung <em>paste</em> 6 digit dari email.</p>
                </div>

                <form method="POST" action="{{ route('recipient.verify-otp', ['token' => $token]) }}" class="space-y-4">
                    @csrf
                    <x-dg.otp-input name="otp" />
                    <x-dg.button type="submit" variant="primary" class="w-full">
                        Verifikasi OTP &amp; Lanjut →
                    </x-dg.button>
                </form>
            </div>
        @endif
    </x-dg.card>
</x-layouts.recipient>
