<?php

namespace App\Services;

use App\Models\Document;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Intervention\Image\ImageManager;

class DocumentEncryptionService
{
    /**
     * Validate, sanitize, encrypt (AES-256-GCM envelope encryption), and store a document.
     */
    public function storeUploadedFile(User $user, UploadedFile $file, string $label, bool $isEphemeral = true): Document
    {
        $realPath = $file->getRealPath();
        if (! $realPath || ! is_readable($realPath)) {
            throw ValidationException::withMessages(['file' => 'File tidak dapat dibaca.']);
        }

        // 1. Validate real MIME type via magic bytes (finfo)
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $detectedMime = $finfo->file($realPath);
        $allowedMimes = config('datagw.allowed_mimes', ['application/pdf', 'image/jpeg', 'image/png']);

        if (! in_array($detectedMime, $allowedMimes, true)) {
            throw ValidationException::withMessages([
                'file' => 'Format file tidak didukung. Hanya PDF, JPG, dan PNG asli yang diperbolehkan.',
            ]);
        }

        $rawBytes = file_get_contents($realPath);
        if ($rawBytes === false) {
            throw ValidationException::withMessages(['file' => 'Gagal membaca konten file.']);
        }

        $pageCount = null;

        // 2. Inspect PDF (password protection & max page count) or sanitize image EXIF
        if ($detectedMime === 'application/pdf') {
            $this->assertValidPdf($rawBytes, $pageCount);
        } else {
            $rawBytes = $this->stripImageExif($rawBytes, $detectedMime);
        }

        // 3. Envelope Encryption: random 32-byte DEK + 12-byte GCM IV
        $dek = random_bytes(32);
        $iv = random_bytes(12);
        $authTag = '';

        $ciphertext = openssl_encrypt(
            $rawBytes,
            'aes-256-gcm',
            $dek,
            OPENSSL_RAW_DATA,
            $iv,
            $authTag
        );

        if ($ciphertext === false || $authTag === '') {
            throw new \RuntimeException('Gagal mengenkripsi dokumen dengan AES-256-GCM.');
        }

        $fileSha256 = hash('sha256', $rawBytes);
        $disk = config('datagw.private_disk', 'local');
        $storagePath = 'vault/' . $user->id . '/' . Str::uuid()->toString() . '.enc';

        Storage::disk($disk)->put($storagePath, $ciphertext);

        return Document::create([
            'user_id' => $user->id,
            'label' => trim($label),
            'original_filename' => $this->sanitizeFilename($file->getClientOriginalName()),
            'encrypted_path' => $storagePath,
            'encryption_key_encrypted' => Crypt::encryptString(base64_encode($dek)),
            'iv_nonce' => base64_encode($iv),
            'auth_tag' => base64_encode($authTag),
            'mime_type' => $detectedMime,
            'file_size' => strlen($rawBytes),
            'page_count' => $pageCount,
            'file_sha256' => $fileSha256,
            'is_ephemeral' => $isEphemeral,
        ]);
    }

    /**
     * Decrypt a stored document back into raw binary bytes.
     */
    public function decryptDocument(Document $document): string
    {
        $disk = config('datagw.private_disk', 'local');
        if (! Storage::disk($disk)->exists($document->encrypted_path)) {
            throw new \RuntimeException('File terenkripsi tidak ditemukan di storage privat.');
        }

        $ciphertext = Storage::disk($disk)->get($document->encrypted_path);
        $dek = base64_decode(Crypt::decryptString($document->encryption_key_encrypted), true);
        $iv = base64_decode($document->iv_nonce, true);
        $authTag = base64_decode($document->auth_tag, true);

        $plaintext = openssl_decrypt(
            $ciphertext,
            'aes-256-gcm',
            $dek,
            OPENSSL_RAW_DATA,
            $iv,
            $authTag
        );

        if ($plaintext === false) {
            throw new \RuntimeException('Gagal mendekripsi dokumen (integritas GCM tidak valid).');
        }

        return $plaintext;
    }

    /**
     * Permanently delete encrypted binary from disk and soft-delete the DB record
     * so download_logs snapshots remain intact.
     */
    public function purgeDocument(Document $document): void
    {
        $disk = config('datagw.private_disk', 'local');
        if (Storage::disk($disk)->exists($document->encrypted_path)) {
            Storage::disk($disk)->delete($document->encrypted_path);
        }

        if (! $document->trashed()) {
            $document->delete();
        }
    }

    private function assertValidPdf(string $bytes, ?int &$pageCount): void
    {
        if (! str_starts_with($bytes, '%PDF-')) {
            throw ValidationException::withMessages(['file' => 'Header PDF tidak valid.']);
        }

        // Detect encrypted / password-protected PDF
        if (preg_match('/\/Encrypt\b/', $bytes) === 1) {
            throw ValidationException::withMessages([
                'file' => 'PDF terproteksi password tidak dapat diberi watermark. Lepas proteksi password terlebih dahulu.',
            ]);
        }

        // Count pages (lightweight heuristic + fallback)
        preg_match_all('/\/Type\s*\/Page\b(?!s)/', $bytes, $matches);
        $count = max(1, count($matches[0] ?? []));
        $maxPages = (int) config('datagw.max_pdf_pages', 20);

        if ($count > $maxPages) {
            throw ValidationException::withMessages([
                'file' => "Jumlah halaman PDF melebihi batas maksimal ({$maxPages} halaman).",
            ]);
        }

        $pageCount = $count;
    }

    private function stripImageExif(string $bytes, string $mime): string
    {
        try {
            $manager = ImageManager::gd();
            $image = $manager->decodeBinary($bytes);

            return $mime === 'image/png'
                ? (string) $image->encodeUsingMediaType('image/png')
                : (string) $image->encodeUsingMediaType('image/jpeg', quality: 92);
        } catch (\Throwable) {
            // If GD re-encoding fails for any edge case, return original validated bytes
            return $bytes;
        }
    }

    private function sanitizeFilename(string $filename): string
    {
        $clean = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($filename));
        return Str::limit($clean ?: 'dokumen', 180, '');
    }
}
