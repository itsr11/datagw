<x-layouts.app :title="'Dashboard Amplop'">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Amplop Berbagi</h1>
            <p class="text-sm text-slate-500 mt-0.5">Pantau status tautan, persetujuan UU PDP, dan riwayat unduhan dokumen Anda.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <x-dg.button href="{{ route('documents.index') }}" variant="secondary">
                Vault Dokumen
            </x-dg.button>
            <x-dg.button href="{{ route('envelopes.create') }}" variant="primary">
                + Buat Amplop
            </x-dg.button>
        </div>
    </div>

    <div class="space-y-3">
        @forelse($envelopes as $envelope)
            <x-dg.card padding="p-4 sm:p-5" class="hover:border-slate-300 transition">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="{{ route('envelopes.show', $envelope) }}" class="text-base font-bold text-slate-900 hover:text-emerald-700 truncate">
                                {{ $envelope->event_name }}
                            </a>
                            <x-dg.badge :status="$envelope->status">{{ strtoupper($envelope->status) }}</x-dg.badge>
                        </div>
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs font-mono text-slate-500">
                            <span>Kepada: {{ $envelope->recipient_email }}</span>
                            <span>· {{ $envelope->documents_count }} dokumen</span>
                            <span>· {{ $envelope->download_logs_count }} unduhan</span>
                            <span>· Kedaluwarsa {{ $envelope->expires_at->timezone('Asia/Jakarta')->format('d M Y H:i') }} WIB</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <x-dg.button href="{{ route('envelopes.show', $envelope) }}" variant="secondary" size="sm">
                            Detail &amp; Audit Log →
                        </x-dg.button>
                    </div>
                </div>
            </x-dg.card>
        @empty
            <x-dg.card class="text-center py-14">
                <p class="text-base font-bold text-slate-900">Belum ada Amplop Berbagi.</p>
                <p class="text-sm text-slate-500 mt-1 mb-5">Unggah KTP/NPWP ke Vault, lalu buat amplop terkunci Email OTP untuk dikirim via WhatsApp.</p>
                <x-dg.button href="{{ route('envelopes.create') }}" variant="primary">
                    Buat Amplop Pertama →
                </x-dg.button>
            </x-dg.card>
        @endforelse
    </div>
</x-layouts.app>
