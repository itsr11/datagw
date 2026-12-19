<x-layouts.app :title="'Vault Dokumen'">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Vault Dokumen Terenkripsi</h1>
            <p class="text-sm text-slate-500 mt-0.5">File dienkripsi AES-256-GCM di storage privat. Maksimal 5MB (PDF/JPG/PNG, max 20 halaman PDF).</p>
        </div>
        <x-dg.button href="{{ route('envelopes.create') }}" variant="primary">
            + Buat Amplop Berbagi
        </x-dg.button>
    </div>

    <div class="grid lg:grid-cols-12 gap-6 items-start">
        {{-- Upload Form --}}
        <x-dg.card class="lg:col-span-4">
            <h2 class="text-base font-bold text-slate-900 mb-4">Unggah Dokumen Baru</h2>
            <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div>
                    <label for="label" class="block text-xs font-semibold text-slate-700 mb-1.5">Label Dokumen</label>
                    <input
                        id="label"
                        name="label"
                        type="text"
                        placeholder="misal: KTP 2026 / NPWP"
                        value="{{ old('label') }}"
                        required
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none"
                    >
                </div>

                <div>
                    <label for="file" class="block text-xs font-semibold text-slate-700 mb-1.5">Pilih File (PDF, JPG, PNG)</label>
                    <input
                        id="file"
                        name="file"
                        type="file"
                        accept=".pdf,.jpg,.jpeg,.png"
                        required
                        class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-800 hover:file:bg-slate-200 cursor-pointer"
                    >
                </div>

                <label class="flex items-start gap-2.5 p-3 rounded-xl bg-amber-50/70 border border-amber-200/80 cursor-pointer">
                    <input type="hidden" name="is_ephemeral" value="0">
                    <input type="checkbox" name="is_ephemeral" value="1" checked class="mt-0.5 rounded border-amber-400 text-emerald-600 focus:ring-emerald-500">
                    <span class="text-xs text-slate-700 leading-relaxed">
                        <strong class="text-slate-900">Mode Ephemeral (Direkomendasikan)</strong><br>
                        Hapus otomatis dari server setelah semua amplop kedaluwarsa.
                    </span>
                </label>

                <x-dg.button type="submit" variant="dark" class="w-full">
                    Enkripsi &amp; Simpan
                </x-dg.button>
            </form>
        </x-dg.card>

        {{-- Document List --}}
        <div class="lg:col-span-8 space-y-3">
            @forelse($documents as $doc)
                <x-dg.card padding="p-4 sm:p-5" class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-start gap-3.5 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center font-mono text-[11px] font-bold text-slate-700 shrink-0">
                            {{ $doc->isPdf() ? 'PDF' : 'IMG' }}
                        </div>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-sm font-bold text-slate-900 truncate">{{ $doc->label }}</h3>
                                @if($doc->is_ephemeral)
                                    <x-dg.badge status="ephemeral">EPHEMERAL</x-dg.badge>
                                @else
                                    <x-dg.badge status="active">VAULT</x-dg.badge>
                                @endif
                            </div>
                            <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs font-mono text-slate-500">
                                <span>{{ $doc->formattedSize() }}</span>
                                @if($doc->page_count)
                                    <span>· {{ $doc->page_count }} hal</span>
                                @endif
                                <span>· SHA256: {{ substr($doc->file_sha256, 0, 12) }}…</span>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('documents.destroy', $doc) }}" onsubmit="return confirm('Hapus permanen dokumen ini dari storage?');">
                        @csrf
                        @method('DELETE')
                        <x-dg.button type="submit" variant="secondary" size="sm" class="text-rose-600 hover:bg-rose-50 hover:border-rose-200">
                            Hapus Permanen
                        </x-dg.button>
                    </form>
                </x-dg.card>
            @empty
                <x-dg.card class="text-center py-12">
                    <p class="text-sm font-medium text-slate-700">Vault masih kosong.</p>
                    <p class="text-xs text-slate-500 mt-1">Unggah KTP, NPWP, atau dokumen PDF/gambar pertama Anda di formulir sebelah kiri.</p>
                </x-dg.card>
            @endforelse
        </div>
    </div>
</x-layouts.app>
