<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ ($title ?? 'Akses Dokumen Aman') . ' — ' . config('datagw.app_name', 'Data Gw') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 font-sans antialiased min-h-screen flex flex-col">
    <header class="bg-white border-b border-slate-200">
        <div class="max-w-xl mx-auto px-4 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}">
                <x-dg.logo theme="light" size="sm" />
            </a>
            <span class="font-mono text-[11px] px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                UU PDP · TERENKRIPSI
            </span>
        </div>
    </header>

    <main class="flex-1 max-w-xl w-full mx-auto px-4 py-8 sm:py-12">
        @if(session('success'))
            <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-5 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{ $slot }}
    </main>

    <footer class="py-6 text-center text-xs text-slate-500 space-y-1.5">
        <p>Dikirim aman melalui <a href="{{ url('/') }}" class="font-semibold text-slate-700 hover:text-emerald-600">{{ config('datagw.app_name') }}</a>.</p>
        <p class="font-mono text-[11px] text-slate-400">Zero Trackers · <a href="{{ route('legal') }}" class="underline hover:text-slate-600">Privasi &amp; Disclaimer UU PDP</a></p>
    </footer>
</body>
</html>
