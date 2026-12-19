<x-layouts.landing :title="'Privasi & Disclaimer UU PDP — ' . config('datagw.app_name')">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 py-16 space-y-10">
        <div class="flex items-center justify-between">
            <a href="{{ url('/') }}"><x-dg.logo theme="dark" /></a>
            <a href="{{ url('/') }}" class="text-sm text-slate-400 hover:text-white">← Kembali</a>
        </div>

        <x-dg.card variant="glass" id="privasi" class="space-y-3">
            <h1 class="text-xl font-bold text-white">Kebijakan Privasi & Kepatuhan UU PDP</h1>
            <p class="text-sm text-slate-300 leading-relaxed">
                {{ config('datagw.app_name') }} menerapkan prinsip <strong>Purpose Limitation</strong>, <strong>Explicit Consent</strong>, dan <strong>Storage Limitation</strong> selaras dengan UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi. Seluruh dokumen dienkripsi <em>at-rest</em> dengan AES-256-GCM dan halaman ini bebas dari skrip pelacak pihak ketiga.
            </p>
        </x-dg.card>

        <x-dg.card variant="glass" id="disclaimer" class="space-y-3">
            <h2 class="text-xl font-bold text-white">Batasan Tanggung Jawab (Disclaimer)</h2>
            <p class="text-sm text-slate-300 leading-relaxed">
                Sistem tidak mengklaim dapat mencegah <em>screenshot</em> atau menghapus paksa file yang telah disimpan di perangkat lokal penerima. {{ config('datagw.app_name') }} menyediakan mekanisme pengamanan saat transfer, verifikasi kepemilikan email, <em>dynamic watermark</em> pencegahan, serta <em>tamper-evident audit &amp; download log</em> sebagai alat bukti sah.
            </p>
        </x-dg.card>
    </div>
</x-layouts.landing>
