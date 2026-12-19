<x-layouts.recipient :title="'Persetujuan UU PDP'">
    <x-dg.card x-data="{ agreed: false }" class="space-y-5">
        <div class="space-y-1">
            <x-dg.badge status="verified">EMAIL TERVERIFIKASI</x-dg.badge>
            <h1 class="text-xl font-bold text-slate-900 pt-1">Formulir Persetujuan UU PDP</h1>
            <p class="text-sm text-slate-500">
                Amplop: <strong class="text-slate-800">{{ $envelope->event_name }}</strong> · Penerima: <span class="font-mono text-xs">{{ $envelope->recipient_email }}</span>
            </p>
        </div>

        <form method="POST" action="{{ route('recipient.consent', ['envelope' => $envelope->id]) }}" class="space-y-4">
            @csrf

            <div>
                <label for="purpose_text" class="block text-xs font-semibold text-slate-700 mb-1.5">Tujuan Penggunaan Data (Akan Tercetak pada Watermark)</label>
                <input
                    id="purpose_text"
                    name="purpose_text"
                    type="text"
                    value="{{ old('purpose_text', 'Kelengkapan Administrasi / SPJ ' . $envelope->event_name) }}"
                    required
                    maxlength="255"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none"
                >
            </div>

            <div>
                <label for="retention_days" class="block text-xs font-semibold text-slate-700 mb-1.5">Komitmen Retensi / Durasi Simpan</label>
                <select
                    id="retention_days"
                    name="retention_days"
                    required
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none"
                >
                    @foreach($retentionOptions as $days => $label)
                        <option value="{{ $days }}" @selected((string) old('retention_days', '7') === (string) $days)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <label class="flex items-start gap-3 p-4 rounded-xl bg-slate-50 border border-slate-200 cursor-pointer">
                <input
                    type="checkbox"
                    name="agree_uupdp"
                    value="1"
                    x-model="agreed"
                    required
                    class="mt-0.5 rounded border-slate-400 text-emerald-600 focus:ring-emerald-500"
                >
                <span class="text-xs text-slate-700 leading-relaxed">
                    Saya menyatakan tunduk pada <strong>UU No. 27 Tahun 2022 (UU PDP)</strong>, hanya menggunakan dokumen untuk tujuan tertulis di atas, tidak menyebarluaskannya kepada pihak yang tidak berwenang, dan bersedia menghapusnya sesuai komitmen retensi.
                </span>
            </label>

            <x-dg.button type="submit" variant="primary" class="w-full" x-bind:disabled="!agreed">
                Setuju &amp; Buka Daftar Dokumen →
            </x-dg.button>
        </form>
    </x-dg.card>
</x-layouts.recipient>
