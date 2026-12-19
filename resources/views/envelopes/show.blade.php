<x-layouts.app :title="$envelope->event_name">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2.5">
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">{{ $envelope->event_name }}</h1>
                <x-dg.badge :status="$envelope->status">{{ strtoupper($envelope->status) }}</x-dg.badge>
            </div>
            <p class="text-xs font-mono text-slate-500 mt-1">
                Penerima: {{ $envelope->recipient_email }} · Kedaluwarsa: {{ $envelope->expires_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('dashboard') }}" class="text-sm text-slate-500 hover:text-slate-900 px-2">← Kembali</a>
            @if($envelope->status === \App\Models\ShareEnvelope::STATUS_ACTIVE)
                <form method="POST" action="{{ route('envelopes.revoke', $envelope) }}" onsubmit="return confirm('Cabut akses amplop ini secara instan?');">
                    @csrf
                    <x-dg.button type="submit" variant="danger" size="sm">Cabut Akses (Revoke)</x-dg.button>
                </form>
            @endif
        </div>
    </div>

    {{-- Newly generated share link banner --}}
    @if(session('share_url'))
        <div
            x-data="dgClipboard('{{ session('share_url') }}')"
            class="mb-6 rounded-2xl bg-slate-900 text-white p-5 border border-emerald-500/40 shadow-md"
        >
            <p class="text-xs font-mono uppercase tracking-wider text-emerald-400 mb-2">Tautan Amplop (Salin &amp; Kirim ke WhatsApp — Hanya Ditampilkan Sekali)</p>
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <input
                    type="text"
                    readonly
                    value="{{ session('share_url') }}"
                    class="flex-1 rounded-xl bg-slate-950 border border-white/15 px-3.5 py-2.5 text-xs font-mono text-emerald-300 focus:outline-none"
                >
                <x-dg.button type="button" @click="copy()" variant="primary" size="sm">
                    <span x-text="copied ? 'Tersalin ✓' : 'Salin Tautan WA'"></span>
                </x-dg.button>
            </div>
        </div>
    @endif

    <div class="grid lg:grid-cols-12 gap-6 items-start">
        {{-- Left: Documents & Recipient Edit --}}
        <div class="lg:col-span-5 space-y-5">
            <x-dg.card>
                <h2 class="text-sm font-bold text-slate-900 mb-3">Dokumen di Dalam Amplop</h2>
                <div class="space-y-2.5">
                    @foreach($envelope->documents as $doc)
                        <div class="flex items-center justify-between gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-slate-900 truncate">{{ $doc->label }}</p>
                                <p class="text-xs font-mono text-slate-500">
                                    {{ $doc->isPdf() ? 'PDF' : 'IMG' }} · {{ $doc->formattedSize() }}
                                    @if($doc->trashed())
                                        · <span class="text-amber-600">TERHAPUS/PURGED</span>
                                    @endif
                                </p>
                            </div>
                            <span class="font-mono text-xs px-2 py-1 rounded-lg bg-white border border-slate-200 text-slate-700 shrink-0">
                                {{ $doc->pivot->download_count }}/{{ $envelope->max_downloads_per_doc }} unduh
                            </span>
                        </div>
                    @endforeach
                </div>
            </x-dg.card>

            @if($envelope->status === \App\Models\ShareEnvelope::STATUS_ACTIVE && ! $envelope->hasAnyDownloads())
                <x-dg.card>
                    <h2 class="text-sm font-bold text-slate-900 mb-1">Ubah Email Penerima</h2>
                    <p class="text-xs text-slate-500 mb-3">Salah ketik email panitia? Anda bisa memperbaruinya selama belum ada unduhan.</p>
                    <form method="POST" action="{{ route('envelopes.update-recipient', $envelope) }}" class="flex items-center gap-2">
                        @csrf
                        @method('PATCH')
                        <input
                            type="email"
                            name="recipient_email"
                            value="{{ $envelope->recipient_email }}"
                            required
                            class="flex-1 rounded-xl border border-slate-300 px-3 py-2 text-xs font-mono text-slate-900 focus:border-emerald-500 focus:outline-none"
                        >
                        <x-dg.button type="submit" variant="dark" size="sm">Simpan</x-dg.button>
                    </form>
                </x-dg.card>
            @endif
        </div>

        {{-- Right: Consent Logs & Download Logs --}}
        <div class="lg:col-span-7 space-y-5">
            <x-dg.card>
                <h2 class="text-sm font-bold text-slate-900 mb-3">Log Persetujuan UU PDP (Consent Logs)</h2>
                @forelse($envelope->consentLogs as $consent)
                    <div class="p-4 rounded-xl bg-emerald-50/50 border border-emerald-200/80 space-y-2 mb-3 last:mb-0">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="text-xs font-mono font-semibold text-emerald-800">{{ $consent->recipient_email }}</span>
                            <span class="text-xs font-mono text-slate-500">{{ $consent->consented_at->timezone('Asia/Jakarta')->format('d M Y H:i:s') }} WIB</span>
                        </div>
                        <p class="text-sm text-slate-800"><strong>Tujuan:</strong> {{ $consent->purpose_text }}</p>
                        <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs font-mono text-slate-600">
                            <span>Retensi: {{ $consent->retentionLabel() }}</span>
                            <span>IP: {{ $consent->ip_address }}</span>
                            <span>Versi: {{ $consent->consent_version }}</span>
                        </div>
                        <div class="text-[11px] font-mono text-slate-500 bg-white/80 rounded-lg px-2.5 py-1.5 border border-emerald-200/60 break-all">
                            SHA-256: {{ $consent->payload_sha256 }}
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-500">Belum ada persetujuan dari penerima.</p>
                @endforelse
            </x-dg.card>

            <x-dg.card>
                <h2 class="text-sm font-bold text-slate-900 mb-3">Riwayat Unduhan per File (Download Logs)</h2>
                @forelse($envelope->downloadLogs as $log)
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-1.5 mb-3 last:mb-0">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="text-sm font-bold text-slate-900">{{ $log->document_label_snapshot }}</span>
                            <span class="text-xs font-mono text-slate-500">{{ $log->downloaded_at->timezone('Asia/Jakarta')->format('d M Y H:i:s') }} WIB</span>
                        </div>
                        <div class="text-xs font-mono text-slate-600">IP: {{ $log->ip_address }}</div>
                        <div class="text-[11px] font-mono text-slate-500 space-y-0.5 pt-1 break-all">
                            <div>ORIG SHA-256: {{ $log->original_file_sha256 }}</div>
                            <div>WMRK SHA-256: {{ $log->watermarked_file_sha256 }}</div>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-500">Belum ada file yang diunduh.</p>
                @endforelse
            </x-dg.card>
        </div>
    </div>
</x-layouts.app>
