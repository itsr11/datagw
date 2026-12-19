<x-layouts.app :title="'Buat Amplop Berbagi'">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Buat Amplop Berbagi</h1>
            <p class="text-sm text-slate-500 mt-0.5">Kunci dokumen ke 1 email penerima dengan verifikasi OTP &amp; Dynamic Watermark.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="text-sm text-slate-500 hover:text-slate-900">← Kembali</a>
    </div>

    @if($documents->isEmpty())
        <x-dg.card class="text-center py-12">
            <p class="text-sm font-semibold text-slate-800">Anda belum memiliki dokumen di Vault.</p>
            <p class="text-xs text-slate-500 mt-1 mb-4">Unggah minimal satu dokumen (PDF/JPG/PNG) terlebih dahulu.</p>
            <x-dg.button href="{{ route('documents.index') }}" variant="dark">
                Buka Vault Dokumen →
            </x-dg.button>
        </x-dg.card>
    @else
        <x-dg.card class="max-w-2xl">
            <form method="POST" action="{{ route('envelopes.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="event_name" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Acara / Instansi</label>
                    <input
                        id="event_name"
                        name="event_name"
                        type="text"
                        placeholder="misal: SPJ Narasumber Seminar Nasional Pemda X"
                        value="{{ old('event_name') }}"
                        required
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none"
                    >
                </div>

                <div>
                    <label for="recipient_email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email Penerima (Panitia / HRD)</label>
                    <input
                        id="recipient_email"
                        name="recipient_email"
                        type="email"
                        placeholder="panitia@instansi.go.id"
                        value="{{ old('recipient_email') }}"
                        required
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-mono text-slate-900 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none"
                    >
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label for="expiry_hours" class="block text-xs font-semibold text-slate-700 mb-1.5">Masa Berlaku (Jam)</label>
                        <input
                            id="expiry_hours"
                            name="expiry_hours"
                            type="number"
                            min="1"
                            max="720"
                            value="{{ old('expiry_hours', config('datagw.default_expiry_hours', 48)) }}"
                            required
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-mono text-slate-900 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none"
                        >
                    </div>
                    <div>
                        <label for="max_downloads_per_doc" class="block text-xs font-semibold text-slate-700 mb-1.5">Batas Unduh per Dokumen</label>
                        <input
                            id="max_downloads_per_doc"
                            name="max_downloads_per_doc"
                            type="number"
                            min="1"
                            max="20"
                            value="{{ old('max_downloads_per_doc', config('datagw.default_max_downloads_per_doc', 2)) }}"
                            required
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-mono text-slate-900 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none"
                        >
                    </div>
                </div>

                <div>
                    <span class="block text-xs font-semibold text-slate-700 mb-2">Pilih Dokumen untuk Amplop Ini</span>
                    <div class="space-y-2 max-h-64 overflow-y-auto pr-1">
                        @foreach($documents as $doc)
                            <label class="flex items-center justify-between gap-3 p-3 rounded-xl border border-slate-200 hover:border-emerald-400 cursor-pointer transition">
                                <span class="flex items-center gap-3 min-w-0">
                                    <input
                                        type="checkbox"
                                        name="document_ids[]"
                                        value="{{ $doc->id }}"
                                        class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"
                                    >
                                    <span class="min-w-0">
                                        <span class="block text-sm font-semibold text-slate-900 truncate">{{ $doc->label }}</span>
                                        <span class="block text-xs font-mono text-slate-500">{{ $doc->isPdf() ? 'PDF' : 'IMG' }} · {{ $doc->formattedSize() }}</span>
                                    </span>
                                </span>
                                @if($doc->is_ephemeral)
                                    <x-dg.badge status="ephemeral">EPHEMERAL</x-dg.badge>
                                @endif
                            </label>
                        @endforeach
                    </div>
                </div>

                <label class="flex items-start gap-2.5 p-3 rounded-xl bg-emerald-50/70 border border-emerald-200/80 cursor-pointer">
                    <input type="hidden" name="send_email_invite" value="0">
                    <input type="checkbox" name="send_email_invite" value="1" checked class="mt-0.5 rounded border-emerald-400 text-emerald-600 focus:ring-emerald-500">
                    <span class="text-xs text-slate-700 leading-relaxed">
                        <strong class="text-slate-900">Kirim juga Magic Link langsung ke email penerima</strong><br>
                        Penerima bisa klik langsung dari inbox (berlaku {{ config('datagw.magic_link_expiry_minutes') }} menit) atau pakai tautan WA + Email OTP.
                    </span>
                </label>

                <div class="pt-2 flex items-center justify-end gap-3">
                    <x-dg.button href="{{ route('dashboard') }}" variant="secondary">Batal</x-dg.button>
                    <x-dg.button type="submit" variant="primary">Buat &amp; Hasilkan Tautan →</x-dg.button>
                </div>
            </form>
        </x-dg.card>
    @endif
</x-layouts.app>
