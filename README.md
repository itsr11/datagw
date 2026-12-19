![Data Gw — Data Gw, Kendali Gw.](public/images/brand/og-banner.jpg)

# Data Gw — Data Gw, Kendali Gw.

> **Open Source** (MIT License) · Dibuat oleh [**Itsar (@itsr11)**](https://github.com/itsr11)

Kirim KTP, NPWP, dan dokumen identitas sensitif lewat satu tautan terenkripsi — terkunci Email OTP / Magic Link, ber-*watermark* dinamis, dan otomatis terhapus. Selaras dengan **UU No. 27 Tahun 2022 (UU PDP)**.

## Fitur Utama
- **Landing Page Modern & Parallax** (*Obsidian Vault*, Plus Jakarta Sans + IBM Plex Mono, *100% self-hosted fonts*, *zero third-party trackers*).
- **Encrypted File Vault & Mode Ephemeral:** AES-256-GCM *Envelope Encryption* (DEK unik per file) di storage privat.
- **Amplop Berbagi (WA + Email):** Tautan unik terkunci Email OTP 6 digit (tanpa akun panitia) + opsi *Magic Link* sekali pakai dari email.
- **Formulir Explicit Consent UU PDP:** Tujuan tertulis, komitmen retensi (7/14/30 hari/arsip), dan *payload* `SHA-256`.
- **Unduh Individual + Dynamic Watermark:** Panitia unduh file satu per satu (tidak wajib ZIP) dengan *watermark* real-time dan `download_logs` *tamper-evident*.
- **Admin Panel (*Zero Content Access*):** Statistik agregat & manajemen kuota `UNLIMITED` tanpa akses ke isi file pengguna.
- **Login dengan Google (OAuth 2.0)** & **Auto-Purge / Retention Reminder** otomatis.

---

## Deploy Self-Host via Docker (5 Menit)

```bash
git clone https://github.com/itsr11/datagw.git
cd datagw
cp .env.example .env
# Isi APP_KEY, DB_PASSWORD, dan kredensial SMTP (Resend/Brevo/SMTP instansi)
docker compose up -d --build
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --force
```

> **Peringatan Keamanan `APP_KEY`:** `APP_KEY` digunakan sebagai *Master Key* (KEK) untuk membuka kunci enkripsi dokumen di Vault. Simpan cadangan `APP_KEY` dengan aman; jika hilang/berubah tanpa rotasi, dokumen terenkripsi lama tidak dapat didekripsi.

---

## Kontribusi & Lisensi
Proyek ini dirilis secara terbuka di bawah lisensi **MIT** — lihat [LICENSE](LICENSE). Kontribusi, *issue*, dan *pull request* sangat diterima di [github.com/itsr11/datagw](https://github.com/itsr11/datagw).

Dibangun dengan penuh perhatian pada privasi data oleh [**Itsar**](https://github.com/itsr11).
