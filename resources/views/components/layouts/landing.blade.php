<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('datagw.app_name', 'Data Gw') . ' — ' . config('datagw.app_tagline', 'Data Gw, Kendali Gw.') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/brand/icon.jpg') }}">
    <meta name="description" content="Kirim KTP & NPWP lewat satu tautan terenkripsi — terkunci OTP, ber-watermark dinamis, dan otomatis terhapus. Selaras UU PDP.">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ config('datagw.app_name', 'Data Gw') }} — {{ config('datagw.app_tagline', 'Data Gw, Kendali Gw.') }}">
    <meta property="og:description" content="Kirim KTP & NPWP lewat satu tautan terenkripsi — terkunci OTP, ber-watermark dinamis, dan otomatis terhapus. Selaras UU PDP.">
    <meta property="og:image" content="{{ asset('images/brand/og-banner.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ asset('images/brand/og-banner.jpg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#07090F] text-slate-100 font-sans antialiased selection:bg-emerald-500/30 selection:text-emerald-200 overflow-x-hidden" x-data="dgParallax()">
    {{ $slot }}
</body>
</html>
