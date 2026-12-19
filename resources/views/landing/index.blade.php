<x-layouts.landing>
    {{-- Global ambient background --}}
    <div class="pointer-events-none fixed inset-0 -z-10">
        <div class="absolute inset-0 bg-[#07090F]"></div>
        <div class="absolute inset-0 dg-noise"></div>
    </div>

    {{-- ============ 1. FLOATING PILL NAVBAR ============ --}}
    <header x-data="{ mobileOpen: false }" class="fixed top-4 inset-x-0 z-50 px-4">
        <div
            :class="scrolled ? 'bg-[#0B0F19]/80 border-white/10 shadow-2xl shadow-black/40' : 'bg-white/[0.03] border-white/[0.06]'"
            class="max-w-5xl mx-auto h-14 pl-4 pr-2 rounded-2xl border backdrop-blur-xl flex items-center justify-between transition-all duration-300"
        >
            <a href="{{ url('/') }}"><x-dg.logo theme="dark" size="sm" /></a>

            <nav class="hidden md:flex items-center gap-1 text-[13px] text-slate-400">
                <a href="#cara-kerja" class="px-3 py-1.5 rounded-lg hover:text-white hover:bg-white/5 transition">Cara Kerja</a>
                <a href="#demo" class="px-3 py-1.5 rounded-lg hover:text-white hover:bg-white/5 transition">Demo</a>
                <a href="#keamanan" class="px-3 py-1.5 rounded-lg hover:text-white hover:bg-white/5 transition">Keamanan</a>
                <a href="#enterprise" class="px-3 py-1.5 rounded-lg hover:text-white hover:bg-white/5 transition">Enterprise</a>
            </nav>

            <div class="hidden md:flex items-center gap-1.5">
                @auth
                    <x-dg.button href="{{ route('dashboard') }}" variant="primary" size="sm">Dashboard →</x-dg.button>
                @else
                    <a href="{{ route('login') }}" class="text-[13px] font-medium text-slate-300 hover:text-white px-3 py-2 transition">Masuk</a>
                    <x-dg.button href="{{ route('register') }}" variant="primary" size="sm">Mulai Gratis</x-dg.button>
                @endauth
            </div>

            <button type="button" @click="mobileOpen = !mobileOpen" class="md:hidden p-2 rounded-lg text-slate-300 hover:bg-white/10 cursor-pointer" aria-label="Menu">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path x-show="!mobileOpen" stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/>
                    <path x-show="mobileOpen" x-cloak stroke-linecap="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div x-show="mobileOpen" x-cloak x-transition.origin.top class="md:hidden max-w-5xl mx-auto mt-2 rounded-2xl border border-white/10 bg-[#0B0F19]/95 backdrop-blur-xl p-3 space-y-1">
            <a href="#cara-kerja" @click="mobileOpen = false" class="block px-3 py-2.5 rounded-lg text-sm text-slate-300 hover:bg-white/5">Cara Kerja</a>
            <a href="#demo" @click="mobileOpen = false" class="block px-3 py-2.5 rounded-lg text-sm text-slate-300 hover:bg-white/5">Demo</a>
            <a href="#keamanan" @click="mobileOpen = false" class="block px-3 py-2.5 rounded-lg text-sm text-slate-300 hover:bg-white/5">Keamanan</a>
            <a href="#enterprise" @click="mobileOpen = false" class="block px-3 py-2.5 rounded-lg text-sm text-slate-300 hover:bg-white/5">Enterprise</a>
            <div class="grid grid-cols-2 gap-2 pt-2">
                @auth
                    <x-dg.button href="{{ route('dashboard') }}" variant="primary" class="col-span-2">Dashboard →</x-dg.button>
                @else
                    <x-dg.button href="{{ route('login') }}" variant="glass">Masuk</x-dg.button>
                    <x-dg.button href="{{ route('register') }}" variant="primary">Mulai Gratis</x-dg.button>
                @endauth
            </div>
        </div>
    </header>

    {{-- ============ 2. HERO — CENTERED + 3D TILT ENVELOPE ============ --}}
    <section class="relative isolate pt-36 sm:pt-44 pb-16 overflow-hidden">
        <div class="absolute inset-0 -z-10 dg-aurora" data-parallax :style="layerStyle(0.25)"></div>
        <div class="absolute inset-0 -z-10 bg-crypto-grid dg-fade-mask" data-parallax :style="layerStyle(0.1)"></div>

        <div class="max-w-5xl mx-auto px-4 sm:px-6 text-center">
            <a href="#keamanan" class="inline-flex items-center gap-2 pl-1.5 pr-3 py-1 rounded-full border border-white/10 bg-white/[0.04] text-xs text-slate-300 hover:border-emerald-500/40 transition">
                <span class="px-2 py-0.5 rounded-full bg-emerald-500/15 text-emerald-300 font-mono text-[10px]">UU PDP</span>
                Open source · Zero tracker
                <span class="text-slate-500">→</span>
            </a>

            <h1 class="mt-7 text-[44px] leading-[1.02] sm:text-7xl lg:text-[88px] font-extrabold tracking-[-0.04em] text-white">
                Data Gw,<br class="sm:hidden">
                <span class="relative inline-block">
                    <span class="bg-gradient-to-br from-emerald-300 via-emerald-400 to-sky-400 bg-clip-text text-transparent">Kendali Gw.</span>
                    <svg class="absolute -bottom-2 left-0 w-full h-3 text-emerald-400/60" viewBox="0 0 300 12" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M2 9 C 80 2, 220 2, 298 8" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                    </svg>
                </span>
            </h1>

            <p class="mt-7 text-base sm:text-lg text-slate-400 max-w-xl mx-auto">
                Berhenti kirim KTP lewat chat. Satu tautan terkunci OTP, ber-watermark, lalu hilang sendiri.
            </p>

            <div class="mt-9 flex flex-col sm:flex-row items-center justify-center gap-3">
                <x-dg.button href="{{ auth()->check() ? route('dashboard') : route('register') }}" variant="primary" size="lg" class="w-full sm:w-auto shadow-lg shadow-emerald-500/25">
                    Buat Amplop Aman →
                </x-dg.button>
                <x-dg.button href="#demo" variant="glass" size="lg" class="w-full sm:w-auto">
                    Lihat Demo
                </x-dg.button>
            </div>
        </div>

        {{-- 3D Envelope Visual --}}
        <div
            x-data="dgTilt(7)"
            @mousemove="move($event)"
            @mouseleave="reset()"
            class="relative isolate max-w-4xl mx-auto mt-16 sm:mt-20 px-4 sm:px-6"
        >
            <div class="absolute left-1/2 -translate-x-1/2 top-10 w-2/3 h-2/3 bg-emerald-500/20 blur-[100px] rounded-full -z-10"></div>

            <div class="dg-tilt" :style="tiltStyle">
                <div class="dg-gradient-border rounded-[28px] bg-[#0B111C]/90 backdrop-blur-xl p-2 shadow-[0_40px_120px_-20px_rgba(0,0,0,0.8)]" data-parallax :style="layerStyle(-0.05)">
                    {{-- Window chrome --}}
                    <div class="flex items-center justify-between px-4 py-3">
                        <div class="flex gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-white/10"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-white/10"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-white/10"></span>
                        </div>
                        <div class="font-mono text-[11px] text-slate-500 px-3 py-1 rounded-md bg-white/[0.04] border border-white/5">datagw.id/s/••••••••</div>
                        <span class="w-12"></span>
                    </div>

                    <div class="grid md:grid-cols-5 gap-2">
                        {{-- Document Preview --}}
                        <div class="md:col-span-3 relative rounded-2xl bg-gradient-to-br from-slate-100 to-slate-300 p-6 sm:p-8 overflow-hidden min-h-[240px]">
                            <div class="absolute inset-x-0 top-0 h-1/4 dg-scan pointer-events-none"></div>

                            <div class="flex items-center justify-between border-b border-slate-400/40 pb-3">
                                <span class="text-[11px] font-bold tracking-wider text-slate-700">KARTU IDENTITAS · CONTOH</span>
                                <span class="font-mono text-[11px] text-slate-500">3174 •••• •••• 0001</span>
                            </div>
                            <div class="mt-5 flex gap-5">
                                <div class="w-20 h-24 rounded-lg bg-slate-400/50 border border-slate-500/20 shrink-0"></div>
                                <div class="space-y-2.5 pt-1 flex-1">
                                    <div class="h-3 w-3/4 rounded bg-slate-500/40"></div>
                                    <div class="h-2.5 w-1/2 rounded bg-slate-400/50"></div>
                                    <div class="h-2.5 w-2/3 rounded bg-slate-400/50"></div>
                                    <div class="h-2.5 w-1/3 rounded bg-slate-400/50"></div>
                                </div>
                            </div>

                            <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center gap-8 -rotate-[16deg] select-none">
                                @foreach([0.35, 0.5, 0.35] as $op)
                                    <span class="font-mono text-[11px] font-semibold tracking-widest text-rose-700 whitespace-nowrap" style="opacity: {{ $op }}">
                                        KHUSUS SPJ SEMINAR · panitia@instansi.go.id · 19-12-2026 14:02
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        {{-- Audit Panel --}}
                        <div class="md:col-span-2 rounded-2xl bg-white/[0.03] border border-white/5 p-5 flex flex-col gap-4">
                            <div class="flex items-center justify-between">
                                <span class="font-mono text-[10px] tracking-widest text-slate-500">AUDIT LOG</span>
                                <span class="inline-flex items-center gap-1.5 font-mono text-[10px] text-emerald-300">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span> LIVE
                                </span>
                            </div>

                            <ol class="space-y-3 text-[12px]">
                                @foreach([
                                    ['OTP terverifikasi', '14:01', 'emerald'],
                                    ['Consent UU PDP', '14:02', 'emerald'],
                                    ['KTP diunduh · 1/2', '14:02', 'sky'],
                                    ['Auto-purge', '47j 58m', 'amber'],
                                ] as [$label, $time, $color])
                                    <li class="flex items-center justify-between gap-3">
                                        <span class="flex items-center gap-2.5 text-slate-300">
                                            <span @class([
                                                'w-1.5 h-1.5 rounded-full',
                                                'bg-emerald-400' => $color === 'emerald',
                                                'bg-sky-400' => $color === 'sky',
                                                'bg-amber-400' => $color === 'amber',
                                            ])></span>
                                            {{ $label }}
                                        </span>
                                        <span class="font-mono text-slate-500">{{ $time }}</span>
                                    </li>
                                @endforeach
                            </ol>

                            <div class="mt-auto rounded-xl bg-black/30 border border-white/5 px-3 py-2.5 font-mono text-[10px] text-slate-500 break-all">
                                <span class="text-emerald-400">sha256</span> 8f4e2a91c07d…b3e5c91a
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Floating chips --}}
            <div class="hidden sm:block absolute -left-2 top-1/3 dg-glass rounded-2xl px-4 py-3 shadow-xl" data-parallax :style="layerStyle(-0.2)">
                <div class="font-mono text-[10px] text-slate-500">ENKRIPSI</div>
                <div class="font-mono text-sm font-semibold text-white">AES-256-GCM</div>
            </div>
            <div class="hidden sm:block absolute -right-2 bottom-10 dg-glass rounded-2xl px-4 py-3 shadow-xl" data-parallax :style="layerStyle(-0.3)">
                <div class="font-mono text-[10px] text-slate-500">EMAIL OTP</div>
                <div class="font-mono text-sm font-semibold text-emerald-300 tracking-[0.2em]">849 201</div>
            </div>
        </div>
    </section>

    {{-- ============ 3. MARQUEE — WHAT YOU PROTECT ============ --}}
    <section class="py-10 border-y border-white/5 bg-white/[0.015]">
        <div class="overflow-hidden dg-marquee-mask">
            <div class="dg-marquee gap-12 font-mono text-sm text-slate-500">
                @for($i = 0; $i < 2; $i++)
                    <div class="flex items-center gap-12 pr-12 shrink-0">
                        @foreach(['KTP', 'NPWP', 'Buku Tabungan', 'Pasfoto', 'Kartu Keluarga', 'Ijazah', 'CV', 'SIM', 'BPJS'] as $item)
                            <span class="flex items-center gap-3 whitespace-nowrap">
                                <span class="text-emerald-500/70">✦</span> {{ $item }}
                            </span>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
    </section>

    {{-- ============ 4. BEFORE vs AFTER ============ --}}
    <section class="py-24">
        <div class="max-w-5xl mx-auto px-4 sm:px-6">
            <h2 class="text-center text-3xl sm:text-5xl font-bold tracking-tight text-white dg-reveal">
                Biasanya di WA. <span class="text-slate-500">Sekarang beda.</span>
            </h2>

            <div class="mt-14 grid md:grid-cols-2 gap-4">
                <div class="rounded-3xl border border-white/5 bg-white/[0.02] p-7 dg-reveal">
                    <div class="flex items-center gap-2 font-mono text-xs text-rose-400">
                        <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span> KIRIM VIA CHAT
                    </div>
                    <ul class="mt-6 space-y-4 text-slate-400">
                        @foreach(['Tersimpan selamanya di galeri orang', 'Bisa diteruskan ke siapa saja', 'Tak ada jejak siapa yang buka', 'Tak ada bukti saat disalahgunakan'] as $item)
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 text-rose-400/80">✕</span> {{ $item }}
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="dg-gradient-border rounded-3xl bg-emerald-500/[0.04] p-7 dg-reveal">
                    <div class="flex items-center gap-2 font-mono text-xs text-emerald-300">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> KIRIM VIA {{ strtoupper(config('datagw.app_name')) }}
                    </div>
                    <ul class="mt-6 space-y-4 text-slate-200">
                        @foreach(['Tautan kedaluwarsa & hapus otomatis', 'Terkunci ke 1 email via OTP', 'Watermark nama & tujuan penerima', 'Log SHA-256 sebagai bukti sah'] as $item)
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 text-emerald-400">✓</span> {{ $item }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ 5. CARA KERJA — STICKY PHONE STORY ============ --}}
    <section id="cara-kerja" class="py-24 border-t border-white/5" x-data="dgSteps()">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 grid lg:grid-cols-2 gap-12 lg:gap-20">
            {{-- Sticky phone --}}
            <div class="hidden lg:block">
                <div class="sticky top-28">
                    <div class="relative mx-auto w-[300px] h-[600px] rounded-[44px] border border-white/10 bg-[#0B111C] p-3 shadow-[0_40px_100px_-20px_rgba(16,185,129,0.25)]">
                        <div class="absolute top-3 left-1/2 -translate-x-1/2 w-24 h-6 rounded-full bg-black z-10"></div>
                        <div class="relative w-full h-full rounded-[34px] bg-slate-50 overflow-hidden">
                            {{-- Step 0: Upload --}}
                            <div x-show="active === 0" x-transition.opacity.duration.400ms class="absolute inset-0 p-5 pt-12 space-y-3">
                                <div class="text-[11px] font-mono text-slate-400">AMPLOP BARU</div>
                                <div class="text-lg font-bold text-slate-900">SPJ Seminar</div>
                                <div class="rounded-xl border border-slate-200 bg-white p-3 text-xs font-mono text-slate-600">panitia@instansi.go.id</div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div class="rounded-xl border border-slate-200 bg-white p-3"><div class="text-[10px] text-slate-400">Kedaluwarsa</div><div class="font-mono text-sm font-semibold text-slate-900">48 jam</div></div>
                                    <div class="rounded-xl border border-slate-200 bg-white p-3"><div class="text-[10px] text-slate-400">Batas unduh</div><div class="font-mono text-sm font-semibold text-slate-900">2×</div></div>
                                </div>
                                @foreach(['KTP 2026', 'NPWP'] as $doc)
                                    <div class="flex items-center gap-3 rounded-xl border border-emerald-300 bg-emerald-50 p-3">
                                        <span class="w-4 h-4 rounded bg-emerald-500 text-white text-[10px] flex items-center justify-center">✓</span>
                                        <span class="text-sm font-semibold text-slate-800">{{ $doc }}</span>
                                    </div>
                                @endforeach
                                <div class="rounded-xl bg-slate-900 text-white text-center text-sm font-semibold py-3">Salin Tautan WA</div>
                            </div>

                            {{-- Step 1: OTP --}}
                            <div x-show="active === 1" x-cloak x-transition.opacity.duration.400ms class="absolute inset-0 p-5 pt-12 space-y-4">
                                <div class="inline-block px-2 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-[10px] font-mono text-emerald-700">TERKUNCI EMAIL OTP</div>
                                <div class="text-lg font-bold text-slate-900">Masukkan kode</div>
                                <div class="grid grid-cols-6 gap-1.5">
                                    @foreach(str_split('849201') as $d)
                                        <div class="h-11 rounded-lg border border-slate-300 bg-white flex items-center justify-center font-mono text-lg font-semibold text-slate-900">{{ $d }}</div>
                                    @endforeach
                                </div>
                                <div class="rounded-xl bg-emerald-500 text-slate-950 text-center text-sm font-semibold py-3">Verifikasi →</div>
                                <p class="text-[11px] text-slate-500 text-center">Tanpa bikin akun.</p>
                            </div>

                            {{-- Step 2: Consent --}}
                            <div x-show="active === 2" x-cloak x-transition.opacity.duration.400ms class="absolute inset-0 p-5 pt-12 space-y-3">
                                <div class="text-lg font-bold text-slate-900">Persetujuan UU PDP</div>
                                <div class="rounded-xl border border-slate-200 bg-white p-3"><div class="text-[10px] text-slate-400">Tujuan</div><div class="text-xs text-slate-800">SPJ Honorarium Narasumber</div></div>
                                <div class="rounded-xl border border-slate-200 bg-white p-3"><div class="text-[10px] text-slate-400">Retensi</div><div class="text-xs text-slate-800">Hapus dalam 7 hari</div></div>
                                <div class="flex items-start gap-2 rounded-xl bg-slate-100 p-3">
                                    <span class="mt-0.5 w-4 h-4 rounded bg-emerald-500 text-white text-[10px] flex items-center justify-center shrink-0">✓</span>
                                    <span class="text-[11px] text-slate-600">Saya tunduk pada UU No. 27/2022.</span>
                                </div>
                                <div class="rounded-xl bg-emerald-500 text-slate-950 text-center text-sm font-semibold py-3">Setuju & Buka →</div>
                            </div>

                            {{-- Step 3: Download --}}
                            <div x-show="active === 3" x-cloak x-transition.opacity.duration.400ms class="absolute inset-0 p-5 pt-12 space-y-3">
                                <div class="text-lg font-bold text-slate-900">Dokumen</div>
                                @foreach([['KTP 2026', '1/2'], ['NPWP', '2/2']] as [$doc, $q])
                                    <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-white p-3">
                                        <div>
                                            <div class="text-sm font-semibold text-slate-900">{{ $doc }}</div>
                                            <div class="text-[10px] font-mono text-slate-400">Sisa {{ $q }}</div>
                                        </div>
                                        <span class="px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-semibold">Unduh ↓</span>
                                    </div>
                                @endforeach
                                <div class="relative mt-2 rounded-xl bg-gradient-to-br from-slate-200 to-slate-300 h-32 overflow-hidden">
                                    <div class="absolute inset-0 flex items-center justify-center -rotate-12">
                                        <span class="font-mono text-[9px] font-semibold text-rose-700/60 whitespace-nowrap">KHUSUS SPJ · panitia@instansi.go.id</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Steps --}}
            <div>
                <p class="font-mono text-xs tracking-widest text-emerald-400">CARA KERJA</p>
                <h2 class="mt-3 text-3xl sm:text-5xl font-bold tracking-tight text-white">Empat langkah.<br><span class="text-slate-500">Nol drama.</span></h2>

                <div class="mt-12 lg:mt-24 space-y-6 lg:space-y-[28vh] lg:pb-[20vh]">
                    @foreach([
                        ['Kunci ke email penerima', 'Pilih file, isi email panitia, atur batas waktu & unduh.'],
                        ['Penerima verifikasi OTP', 'Buka dari WA, masukkan kode dari email. Tanpa akun.'],
                        ['Setujui tujuan & retensi', 'Wajib isi tujuan dan kapan data dihapus.'],
                        ['Unduh ber-watermark', 'Per file, langsung di HP. Semua tercatat.'],
                    ] as $i => [$title, $desc])
                        <div
                            data-step="{{ $i }}"
                            :class="active === {{ $i }} ? 'border-emerald-500/40 bg-emerald-500/[0.05]' : 'border-white/5 bg-white/[0.02] lg:opacity-50'"
                            class="rounded-3xl border p-6 sm:p-7 transition-all duration-500"
                        >
                            <span class="font-mono text-xs" :class="active === {{ $i }} ? 'text-emerald-300' : 'text-slate-500'">0{{ $i + 1 }}</span>
                            <h3 class="mt-2 text-xl font-bold text-white">{{ $title }}</h3>
                            <p class="mt-1.5 text-slate-400">{{ $desc }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ============ 6. LIVE WATERMARK DEMO ============ --}}
    <section id="demo" class="py-24 border-t border-white/5">
        <div class="max-w-5xl mx-auto px-4 sm:px-6" x-data="dgWatermarkDemo()">
            <div class="text-center dg-reveal">
                <p class="font-mono text-xs tracking-widest text-emerald-400">COBA SEKARANG</p>
                <h2 class="mt-3 text-3xl sm:text-5xl font-bold tracking-tight text-white">Ketik. Lihat watermark-nya.</h2>
            </div>

            <div class="mt-12 dg-gradient-border rounded-[28px] bg-[#0B111C]/80 p-3 dg-reveal">
                <div class="grid lg:grid-cols-5 gap-3">
                    <div class="lg:col-span-2 rounded-2xl bg-white/[0.03] p-5 sm:p-6 space-y-4">
                        <div>
                            <label for="demo-purpose" class="block font-mono text-[10px] tracking-widest text-slate-500 mb-2">TUJUAN</label>
                            <input id="demo-purpose" type="text" x-model="purpose" maxlength="60"
                                class="w-full rounded-xl bg-black/40 border border-white/10 px-4 py-3 text-sm text-white focus:border-emerald-400 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none">
                        </div>
                        <div>
                            <label for="demo-email" class="block font-mono text-[10px] tracking-widest text-slate-500 mb-2">EMAIL PENERIMA</label>
                            <input id="demo-email" type="email" x-model="email" maxlength="60"
                                class="w-full rounded-xl bg-black/40 border border-white/10 px-4 py-3 text-sm font-mono text-white focus:border-emerald-400 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none">
                        </div>
                        <div class="flex p-1 rounded-xl bg-black/40 border border-white/10">
                            <button type="button" @click="docType = 'ktp'" :class="docType === 'ktp' ? 'bg-white text-slate-900' : 'text-slate-400 hover:text-white'" class="flex-1 py-2 rounded-lg text-xs font-mono font-semibold transition cursor-pointer">KTP</button>
                            <button type="button" @click="docType = 'npwp'" :class="docType === 'npwp' ? 'bg-white text-slate-900' : 'text-slate-400 hover:text-white'" class="flex-1 py-2 rounded-lg text-xs font-mono font-semibold transition cursor-pointer">NPWP</button>
                        </div>
                    </div>

                    <div class="lg:col-span-3 space-y-3">
                        <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-slate-100 to-slate-300 text-slate-900 p-6 sm:p-7 min-h-[230px] select-none">
                            <div class="flex items-center justify-between border-b border-slate-400/40 pb-3">
                                <span class="font-bold text-[11px] tracking-wider text-slate-700" x-text="docType === 'ktp' ? 'KARTU IDENTITAS · CONTOH' : 'KARTU NPWP · CONTOH'"></span>
                                <span class="font-mono text-[11px] text-slate-500" x-text="docType === 'ktp' ? '3174 •••• •••• 0001' : '09.254.•••.1-407.000'"></span>
                            </div>
                            <div class="flex items-center gap-5 mt-5">
                                <div class="w-20 h-24 rounded-lg bg-slate-400/50 shrink-0"></div>
                                <div class="space-y-1.5 text-xs">
                                    <div class="font-bold text-slate-800">BUDI SANTOSO</div>
                                    <div class="font-mono text-[11px] text-slate-600" x-text="docType === 'ktp' ? 'JAKARTA, 01-01-1990' : 'KPP PRATAMA JAKARTA'"></div>
                                    <div class="text-[11px] text-slate-500">Dokumen simulasi</div>
                                </div>
                            </div>
                            <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center gap-7 -rotate-[18deg]">
                                <span class="font-mono text-[11px] font-semibold tracking-wider text-rose-700/40 whitespace-nowrap" x-text="watermarkText"></span>
                                <span class="font-mono text-[11px] font-semibold tracking-wider text-rose-700/60 whitespace-nowrap" x-text="watermarkText"></span>
                                <span class="font-mono text-[11px] font-semibold tracking-wider text-rose-700/40 whitespace-nowrap" x-text="watermarkText"></span>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-black/40 border border-white/5 font-mono text-[11px] text-slate-500 overflow-hidden">
                            <span class="text-emerald-400 shrink-0">sha256</span>
                            <span class="truncate" x-text="simulatedHash"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ 7. SECURITY BENTO ============ --}}
    <section id="keamanan" class="py-24 border-t border-white/5">
        <div class="max-w-5xl mx-auto px-4 sm:px-6">
            <div class="max-w-2xl dg-reveal">
                <p class="font-mono text-xs tracking-widest text-emerald-400">KEAMANAN</p>
                <h2 class="mt-3 text-3xl sm:text-5xl font-bold tracking-tight text-white">Privasi bukan fitur.<br><span class="text-slate-500">Itu fondasinya.</span></h2>
            </div>

            <div class="mt-12 grid md:grid-cols-6 gap-4">
                <div class="md:col-span-4 rounded-3xl border border-white/5 bg-white/[0.02] p-7 dg-reveal relative overflow-hidden">
                    <div class="absolute -right-10 -top-10 w-48 h-48 bg-emerald-500/10 blur-3xl rounded-full"></div>
                    <svg class="w-8 h-8 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><rect x="4" y="10" width="16" height="11" rx="2.5"/><path d="M8 10V7a4 4 0 118 0v3"/></svg>
                    <h3 class="mt-5 text-xl font-bold text-white">AES-256-GCM per file</h3>
                    <p class="mt-1.5 text-slate-400">Kunci unik tiap dokumen. Admin pun tak bisa membuka.</p>
                    <div class="mt-6 font-mono text-[11px] text-slate-600 break-all">a3f9••c1e7••8b2d••f04a••9e6c••d512••7a3b••e8f1</div>
                </div>

                <div class="md:col-span-2 rounded-3xl border border-white/5 bg-white/[0.02] p-7 dg-reveal">
                    <svg class="w-8 h-8 text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path d="M12 3l8 3v6c0 4.5-3.4 8.3-8 9-4.6-.7-8-4.5-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/></svg>
                    <h3 class="mt-5 text-xl font-bold text-white">Selaras UU PDP</h3>
                    <p class="mt-1.5 text-slate-400">Consent eksplisit & pengingat hapus.</p>
                </div>

                <div class="md:col-span-2 rounded-3xl border border-white/5 bg-white/[0.02] p-7 dg-reveal">
                    <svg class="w-8 h-8 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/></svg>
                    <h3 class="mt-5 text-xl font-bold text-white">Auto-purge</h3>
                    <p class="mt-1.5 text-slate-400">Kedaluwarsa? Terhapus sendiri.</p>
                </div>

                <div class="md:col-span-4 rounded-3xl border border-white/5 bg-white/[0.02] p-7 dg-reveal">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6">
                        <div>
                            <svg class="w-8 h-8 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path d="M4 6h16M4 12h16M4 18h10"/></svg>
                            <h3 class="mt-5 text-xl font-bold text-white">Log anti-manipulasi</h3>
                            <p class="mt-1.5 text-slate-400">Jejak SHA-256 tiap unduhan. Zero tracker.</p>
                        </div>
                        <div class="font-mono text-[11px] space-y-1.5 text-slate-500 shrink-0">
                            <div><span class="text-emerald-400">✓</span> consent · 14:02:11</div>
                            <div><span class="text-emerald-400">✓</span> download · 14:02:40</div>
                            <div><span class="text-emerald-400">✓</span> purge · 48:00:00</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ 8. SELF-HOST + ENTERPRISE / HRIS ============ --}}
    <section id="enterprise" class="py-24 border-t border-white/5">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 grid lg:grid-cols-2 gap-4">
            <div
                x-data="dgClipboard('git clone {{ config('datagw.github_url') }}\ncp .env.example .env\ndocker compose up -d')"
                class="rounded-3xl border border-white/5 bg-white/[0.02] p-7 sm:p-8 flex flex-col dg-reveal"
            >
                <p class="font-mono text-xs tracking-widest text-emerald-400">OPEN SOURCE</p>
                <h3 class="mt-3 text-2xl sm:text-3xl font-bold tracking-tight text-white">Self-host 5 menit.</h3>
                <p class="mt-2 text-slate-400">Gratis. Data 100% di server Anda.</p>

                <div class="mt-6 rounded-2xl bg-black/50 border border-white/5 overflow-hidden">
                    <div class="flex items-center justify-between px-4 py-2.5 border-b border-white/5">
                        <span class="font-mono text-[11px] text-slate-500">~/datagw</span>
                        <button type="button" @click="copy()" class="font-mono text-[11px] px-2.5 py-1 rounded-md bg-white/5 hover:bg-white/10 text-emerald-300 transition cursor-pointer" x-text="copied ? 'Tersalin ✓' : 'Copy'"></button>
                    </div>
                    <pre class="p-4 font-mono text-xs sm:text-[13px] text-slate-300 overflow-x-auto leading-relaxed"><code><span class="text-slate-600">$</span> git clone {{ config('datagw.github_url') }}
<span class="text-slate-600">$</span> cp .env.example .env
<span class="text-slate-600">$</span> docker compose up -d</code></pre>
                </div>

                <a href="{{ config('datagw.github_url') }}" target="_blank" rel="noopener" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-white hover:text-emerald-300 transition">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 .5a12 12 0 00-3.8 23.4c.6.1.8-.3.8-.6v-2c-3.3.7-4-1.6-4-1.6-.6-1.4-1.4-1.8-1.4-1.8-1-.7.1-.7.1-.7 1.2.1 1.8 1.2 1.8 1.2 1 1.8 2.8 1.3 3.5 1 .1-.8.4-1.3.7-1.6-2.7-.3-5.5-1.3-5.5-6 0-1.3.5-2.4 1.2-3.2-.1-.3-.5-1.5.1-3.2 0 0 1-.3 3.3 1.2a11.5 11.5 0 016 0C17.3 4.7 18.3 5 18.3 5c.7 1.7.2 2.9.1 3.2.8.8 1.2 1.9 1.2 3.2 0 4.6-2.8 5.6-5.5 5.9.4.4.8 1.1.8 2.2v3.3c0 .3.2.7.8.6A12 12 0 0012 .5z"/></svg>
                    Lihat di GitHub →
                </a>
            </div>

            <div class="dg-gradient-border rounded-3xl bg-gradient-to-br from-emerald-500/[0.07] to-sky-500/[0.04] p-7 sm:p-8 flex flex-col dg-reveal">
                <p class="font-mono text-xs tracking-widest text-sky-400">ENTERPRISE &amp; INSTANSI</p>
                <h3 class="mt-3 text-2xl sm:text-3xl font-bold tracking-tight text-white">Integrasi Sistem Bisnis &amp; HRIS</h3>
                <p class="mt-2 text-slate-400">Siap terhubung dengan sistem internal perusahaan atau instansi Anda.</p>

                <div class="mt-6 grid grid-cols-2 gap-2">
                    @foreach(['HRIS', 'ERP', 'Portal SPJ', 'SSO', 'Webhook & API', 'Custom Domain'] as $tag)
                        <div class="flex items-center gap-2 rounded-xl border border-white/10 bg-black/20 px-3 py-2.5 text-sm text-slate-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> {{ $tag }}
                        </div>
                    @endforeach
                </div>

                <div class="mt-auto pt-8">
                    <x-dg.button href="mailto:{{ config('datagw.contact_email') }}?subject=Diskusi%20Integrasi%20{{ rawurlencode(config('datagw.app_name')) }}" variant="primary" class="w-full">
                        Diskusi Integrasi →
                    </x-dg.button>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ 9. FINAL CTA + FOOTER ============ --}}
    <section class="relative isolate py-28 sm:py-36 overflow-hidden border-t border-white/5">
        <div class="absolute inset-0 -z-10 dg-aurora opacity-70"></div>
        <div class="absolute inset-0 -z-10 bg-crypto-grid dg-fade-mask opacity-60"></div>
        <div class="max-w-3xl mx-auto px-4 sm:px-6 text-center dg-reveal">
            <h2 class="text-4xl sm:text-6xl font-extrabold tracking-[-0.03em] text-white">
                KTP lo, <span class="bg-gradient-to-br from-emerald-300 to-sky-400 bg-clip-text text-transparent">aturan lo.</span>
            </h2>
            <p class="mt-5 text-slate-400">Gratis untuk mulai. Tanpa kartu kredit.</p>
            <div class="mt-9">
                <x-dg.button href="{{ auth()->check() ? route('dashboard') : route('register') }}" variant="primary" size="lg" class="shadow-lg shadow-emerald-500/25">
                    Mulai Gratis →
                </x-dg.button>
            </div>
        </div>
    </section>

    <footer class="border-t border-white/5 py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
            <div class="flex items-center gap-3">
                <x-dg.logo theme="dark" size="sm" />
                <span class="font-mono">· by <a href="{{ config('datagw.author_url') }}" target="_blank" rel="noopener" class="text-slate-300 hover:text-emerald-400 transition">{{ config('datagw.author_name') }}</a></span>
            </div>
            <div class="flex items-center gap-5">
                <a href="{{ config('datagw.github_url') }}" target="_blank" rel="noopener" class="hover:text-white transition">GitHub</a>
                <a href="{{ route('legal') }}#privasi" class="hover:text-white transition">Privasi</a>
                <a href="{{ route('legal') }}#disclaimer" class="hover:text-white transition">Disclaimer UU PDP</a>
            </div>
        </div>
    </footer>
</x-layouts.landing>
