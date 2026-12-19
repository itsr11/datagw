<?php

return [
    'app_name' => env('DATAGW_APP_NAME', env('APP_NAME', 'Data Gw')),
    'app_tagline' => env('DATAGW_APP_TAGLINE', 'Data Gw, Kendali Gw.'),
    'app_logo_url' => env('DATAGW_APP_LOGO_URL', null),
    'accent_color' => env('DATAGW_ACCENT_COLOR', '#10B981'),

    // Registration: 'open' | 'invite_only' | 'closed'
    'registration_mode' => env('DATAGW_REGISTRATION_MODE', 'open'),
    'invite_code' => env('DATAGW_INVITE_CODE', null),
    'free_monthly_envelopes' => (int) env('DATAGW_FREE_MONTHLY_ENVELOPES', 5),

    // File & Watermark Limits
    'max_file_size_kb' => (int) env('DATAGW_MAX_FILE_SIZE_KB', 5120), // 5MB
    'max_pdf_pages' => (int) env('DATAGW_MAX_PDF_PAGES', 20),
    'allowed_mimes' => ['application/pdf', 'image/jpeg', 'image/png'],

    // Envelope & Security Defaults
    'default_expiry_hours' => (int) env('DATAGW_DEFAULT_EXPIRY_HOURS', 48),
    'default_max_downloads_per_doc' => (int) env('DATAGW_DEFAULT_MAX_DOWNLOADS', 2),
    'otp_expiry_minutes' => (int) env('DATAGW_OTP_EXPIRY_MINUTES', 10),
    'otp_max_attempts' => (int) env('DATAGW_OTP_MAX_ATTEMPTS', 5),
    'otp_resend_cooldown_seconds' => (int) env('DATAGW_OTP_RESEND_COOLDOWN', 60),
    'magic_link_expiry_minutes' => (int) env('DATAGW_MAGIC_LINK_EXPIRY_MINUTES', 30),
    'recipient_session_minutes' => (int) env('DATAGW_RECIPIENT_SESSION_MINUTES', 45),

    // UU PDP Compliance
    'consent_version' => env('DATAGW_CONSENT_VERSION', '1.0-uu-pdp-2022'),
    'retention_options' => [
        7 => 'Hapus dalam 7 hari',
        14 => 'Hapus dalam 14 hari',
        30 => 'Hapus dalam 30 hari',
        0 => 'Sesuai arsip keuangan instansi',
    ],

    // Storage, Open Source & Author
    'private_disk' => env('DATAGW_PRIVATE_DISK', 'local'),
    'github_url' => env('DATAGW_GITHUB_URL', 'https://github.com/itsr11/datagw'),
    'author_name' => env('DATAGW_AUTHOR_NAME', 'Itsar'),
    'author_url' => env('DATAGW_AUTHOR_URL', 'https://github.com/itsr11'),
    'contact_email' => env('DATAGW_CONTACT_EMAIL', 'itsar@futurehero.id'),
];
