<x-layouts.recipient :title="'Unduh Dokumen'">
    <x-dg.card class="space-y-5">
        <div class="space-y-1">
            <x-dg.badge status="verified">CONSENT TERCATAT</x-dg.badge>
            <h1 class="text-xl font-bold text-slate-900 pt-1">{{ $envelope->event_name }}</h1>
            <p class="text-xs font-mono text-slate-500">
                Tujuan: {{ $consentLog->purpose_text }} · Retensi: {{ $consentLog->retentionLabel() }}
            </p>
        </div>

        <div class="space-y-3">
            @foreach($envelope->documents as $doc)
                @php
                    $remaining = max(0, $envelope->max_downloads_per_doc - (int) $doc->pivot->download_count);
                @endphp
                <div class="flex items-center justify-between gap-3 p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-white border border-slate-200 flex items-center justify-center font-mono text-[11px] font-bold text-slate-700 shrink-0">
                            {{ $doc->isPdf() ? 'PDF' : 'IMG' }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-slate-900 truncate">{{ $doc->label }}</p>
                            <p class="text-xs font-mono text-slate-500">
                                {{ $doc->formattedSize() }} · Sisa kuota: {{ $remaining }}/{{ $envelope->max_downloads_per_doc }}
                            </p>
                        </div>
                    </div>

                    @if($remaining > 0)
                        <x-dg.button
                            href="{{ route('recipient.download', ['envelope' => $envelope->id, 'document' => $doc->id]) }}"
                            variant="dark"
                            size="sm"
                        >
                            Unduh ↓
                        </x-dg.button>
                    @else
                        <x-dg.badge status="exhausted">HABIS</x-dg.badge>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="p-3.5 rounded-xl bg-emerald-50/70 border border-emerald-200/80 text-xs text-emerald-900">
            Setiap file yang Anda unduh otomatis diberi <strong>Dynamic Watermark</strong> dan tercatat dalam log audit SHA-256.
        </div>
    </x-dg.card>
</x-layouts.recipient>
