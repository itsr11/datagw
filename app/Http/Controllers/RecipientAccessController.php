<?php

namespace App\Http\Controllers;

use App\Mail\EnvelopeActivityMail;
use App\Mail\EnvelopeOtpMail;
use App\Models\ConsentLog;
use App\Models\Document;
use App\Models\DownloadLog;
use App\Models\OtpVerification;
use App\Models\ShareEnvelope;
use App\Services\DocumentEncryptionService;
use App\Services\WatermarkService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RecipientAccessController extends Controller
{
    public function __construct(
        private readonly DocumentEncryptionService $encryptionService,
        private readonly WatermarkService $watermarkService,
    ) {
    }

    public function show(Request $request, string $token): View
    {
        $envelope = $this->findEnvelopeByToken($token);

        if (! $envelope || ! $envelope->isAccessible()) {
            return view('recipient.unavailable', [
                'status' => $envelope?->status ?? 'not_found',
            ]);
        }

        $verifiedSession = $this->getVerifiedSession($request, $envelope);

        if (! $verifiedSession) {
            return view('recipient.gate', [
                'envelope' => $envelope,
                'token' => $token,
                'otpSent' => session()->has("otp_sent_{$envelope->id}"),
                'otpCooldownUntil' => session("otp_cooldown_{$envelope->id}"),
            ]);
        }

        $consentLog = $this->getSessionConsent($request, $envelope);

        if (! $consentLog) {
            return view('recipient.consent', [
                'envelope' => $envelope,
                'token' => $token,
                'retentionOptions' => config('datagw.retention_options'),
            ]);
        }

        $envelope->load('documents');

        return view('recipient.downloads', [
            'envelope' => $envelope,
            'token' => $token,
            'consentLog' => $consentLog,
        ]);
    }

    public function magic(Request $request, string $magicToken): RedirectResponse|View
    {
        $hash = hash('sha256', $magicToken);
        $envelope = ShareEnvelope::where('magic_token_hash', $hash)->first();

        if (
            ! $envelope ||
            ! $envelope->isAccessible() ||
            $envelope->magic_token_used_at !== null ||
            ! $envelope->magic_token_expires_at ||
            $envelope->magic_token_expires_at->isPast()
        ) {
            return view('recipient.unavailable', [
                'status' => 'magic_expired',
            ]);
        }

        // Consume one-time magic token and start verified recipient session
        $envelope->update(['magic_token_used_at' => now()]);
        $this->markSessionVerified($request, $envelope);

        // We need a public URL or redirect directly to consent via envelope ID?
        // Since plain public token is hashed, we render consent directly under magic session route!
        return redirect()->route('recipient.session', ['envelope' => $envelope->id]);
    }

    public function sessionAccess(Request $request, ShareEnvelope $envelope): View
    {
        if (! $envelope->isAccessible()) {
            return view('recipient.unavailable', ['status' => $envelope->status]);
        }

        if (! $this->getVerifiedSession($request, $envelope)) {
            return view('recipient.unavailable', ['status' => 'session_expired']);
        }

        $consentLog = $this->getSessionConsent($request, $envelope);

        if (! $consentLog) {
            return view('recipient.consent', [
                'envelope' => $envelope,
                'token' => null,
                'retentionOptions' => config('datagw.retention_options'),
            ]);
        }

        $envelope->load('documents');

        return view('recipient.downloads', [
            'envelope' => $envelope,
            'token' => null,
            'consentLog' => $consentLog,
        ]);
    }

    public function requestOtp(Request $request, string $token): RedirectResponse
    {
        $envelope = $this->findEnvelopeByToken($token);
        if (! $envelope || ! $envelope->isAccessible()) {
            return redirect()->route('recipient.show', ['token' => $token]);
        }

        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $submittedEmail = strtolower(trim($validated['email']));
        $ip = $request->ip() ?? 'unknown';

        // Layered rate limiting: per email, per IP, per envelope (3 req / 15 min)
        $keys = [
            "otp:email:{$submittedEmail}",
            "otp:ip:{$ip}",
            "otp:envelope:{$envelope->id}",
        ];

        foreach ($keys as $key) {
            if (RateLimiter::tooManyAttempts($key, 3)) {
                $seconds = RateLimiter::availableIn($key);
                return back()->withErrors([
                    'email' => "Terlalu banyak permintaan OTP. Coba lagi dalam {$seconds} detik.",
                ]);
            }
        }

        foreach ($keys as $key) {
            RateLimiter::hit($key, 900); // 15 minutes
        }

        // Strict email match without leaking the registered email
        if (! hash_equals($envelope->recipient_email, $submittedEmail)) {
            return back()
                ->withInput()
                ->withErrors(['email' => 'Alamat email tidak sesuai dengan penerima yang terdaftar pada amplop ini.']);
        }

        $otpCode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $envelope->otpVerifications()->whereNull('verified_at')->delete();

        OtpVerification::create([
            'envelope_id' => $envelope->id,
            'otp_hash' => Hash::make($otpCode),
            'expires_at' => now()->addMinutes((int) config('datagw.otp_expiry_minutes', 10)),
            'attempts' => 0,
        ]);

        Mail::to($envelope->recipient_email)->send(new EnvelopeOtpMail($envelope, $otpCode));

        $cooldown = (int) config('datagw.otp_resend_cooldown_seconds', 60);
        session()->put("otp_sent_{$envelope->id}", true);
        session()->put("otp_cooldown_{$envelope->id}", now()->addSeconds($cooldown)->timestamp);

        return redirect()
            ->route('recipient.show', ['token' => $token])
            ->with('success', 'Kode OTP 6 digit telah dikirim ke email Anda. Periksa kotak masuk atau folder spam.');
    }

    public function verifyOtp(Request $request, string $token): RedirectResponse
    {
        $envelope = $this->findEnvelopeByToken($token);
        if (! $envelope || ! $envelope->isAccessible()) {
            return redirect()->route('recipient.show', ['token' => $token]);
        }

        $validated = $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        $otpRecord = $envelope->otpVerifications()
            ->whereNull('verified_at')
            ->latest()
            ->first();

        if (! $otpRecord || $otpRecord->expires_at->isPast()) {
            return back()->withErrors(['otp' => 'Kode OTP sudah kedaluwarsa. Silakan minta kode baru.']);
        }

        $maxAttempts = (int) config('datagw.otp_max_attempts', 5);

        if (! Hash::check($validated['otp'], $otpRecord->otp_hash)) {
            $otpRecord->increment('attempts');

            if ($otpRecord->attempts >= $maxAttempts) {
                $envelope->update(['status' => ShareEnvelope::STATUS_LOCKED]);
                return redirect()
                    ->route('recipient.show', ['token' => $token])
                    ->with('error', 'Tautan dikunci otomatis karena gagal verifikasi OTP 5 kali.');
            }

            $remaining = $maxAttempts - $otpRecord->attempts;
            return back()->withErrors(['otp' => "Kode OTP salah. Sisa percobaan: {$remaining} kali."]);
        }

        $otpRecord->update(['verified_at' => now()]);
        $this->markSessionVerified($request, $envelope);

        return redirect()->route('recipient.show', ['token' => $token]);
    }

    public function submitConsent(Request $request, ShareEnvelope $envelope): RedirectResponse
    {
        if (! $envelope->isAccessible() || ! $this->getVerifiedSession($request, $envelope)) {
            abort(403, 'Sesi verifikasi tidak valid atau amplop tidak aktif.');
        }

        $allowedRetention = array_keys(config('datagw.retention_options', [7 => '', 14 => '', 30 => '', 0 => '']));

        $validated = $request->validate([
            'purpose_text' => ['required', 'string', 'min:5', 'max:255'],
            'retention_days' => ['required', 'integer', 'in:' . implode(',', $allowedRetention)],
            'agree_uupdp' => ['accepted'],
        ]);

        $consentedAt = now();
        $consentVersion = (string) config('datagw.consent_version', '1.0-uu-pdp-2022');

        $payloadForHash = json_encode([
            'envelope_id' => $envelope->id,
            'recipient_email' => $envelope->recipient_email,
            'purpose_text' => trim($validated['purpose_text']),
            'retention_days' => (int) $validated['retention_days'],
            'consent_version' => $consentVersion,
            'ip_address' => $request->ip(),
            'consented_at' => $consentedAt->toIso8601String(),
        ], JSON_UNESCAPED_SLASHES);

        $consentLog = ConsentLog::create([
            'envelope_id' => $envelope->id,
            'recipient_email' => $envelope->recipient_email,
            'purpose_text' => trim($validated['purpose_text']),
            'retention_days' => (int) $validated['retention_days'],
            'consent_version' => $consentVersion,
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 500),
            'payload_sha256' => hash('sha256', (string) $payloadForHash),
            'consented_at' => $consentedAt,
        ]);

        $request->session()->put("dg_consent_{$envelope->id}", $consentLog->id);

        // Notify sender about recipient consent
        Mail::to($envelope->user->email)->send(new EnvelopeActivityMail($envelope, $consentLog));

        return redirect()->route('recipient.session', ['envelope' => $envelope->id]);
    }

    public function download(Request $request, ShareEnvelope $envelope, Document $document): StreamedResponse|RedirectResponse
    {
        if (! $envelope->isAccessible() || ! $this->getVerifiedSession($request, $envelope)) {
            abort(403, 'Sesi verifikasi tidak valid atau amplop tidak aktif.');
        }

        $consentLog = $this->getSessionConsent($request, $envelope);
        if (! $consentLog) {
            return redirect()->route('recipient.session', ['envelope' => $envelope->id]);
        }

        $attachedDoc = $envelope->documents()->where('documents.id', $document->id)->first();
        if (! $attachedDoc) {
            abort(404, 'Dokumen tidak ditemukan dalam amplop ini.');
        }

        if ((int) $attachedDoc->pivot->download_count >= (int) $envelope->max_downloads_per_doc) {
            return back()->with('error', 'Kuota unduhan untuk dokumen ini sudah habis.');
        }

        $plaintext = $this->encryptionService->decryptDocument($document);
        $downloadedAt = now();

        $watermarkLine = sprintf(
            'Khusus %s - Diunduh oleh %s pada %s WIB',
            $consentLog->purpose_text,
            $consentLog->recipient_email,
            $downloadedAt->timezone('Asia/Jakarta')->format('Y-m-d H:i')
        );

        $watermarkedBytes = $this->watermarkService->apply($plaintext, $document->mime_type, $watermarkLine);
        $watermarkedSha256 = hash('sha256', $watermarkedBytes);

        // Update per-document download quota & create tamper-evident download_log snapshot
        $envelope->documents()->updateExistingPivot($document->id, [
            'download_count' => ((int) $attachedDoc->pivot->download_count) + 1,
        ]);

        $downloadLog = DownloadLog::create([
            'envelope_id' => $envelope->id,
            'consent_log_id' => $consentLog->id,
            'document_id' => $document->id,
            'document_label_snapshot' => $document->label,
            'original_file_sha256' => $document->file_sha256,
            'watermarked_file_sha256' => $watermarkedSha256,
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 500),
            'downloaded_at' => $downloadedAt,
        ]);

        $envelope->checkAndMarkExhausted();

        Mail::to($envelope->user->email)->send(new EnvelopeActivityMail($envelope, $consentLog, $downloadLog));

        $ext = match ($document->mime_type) {
            'application/pdf' => 'pdf',
            'image/png' => 'png',
            default => 'jpg',
        };
        $safeBase = preg_replace('/[^A-Za-z0-9_-]+/', '_', $document->label) ?: 'dokumen';
        $downloadName = "{$safeBase}_watermarked.{$ext}";

        return response()->streamDownload(function () use ($watermarkedBytes) {
            echo $watermarkedBytes;
        }, $downloadName, [
            'Content-Type' => $document->mime_type,
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
            'Pragma' => 'no-cache',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function findEnvelopeByToken(string $token): ?ShareEnvelope
    {
        return ShareEnvelope::where('token_hash', hash('sha256', $token))->first();
    }

    private function markSessionVerified(Request $request, ShareEnvelope $envelope): void
    {
        $ttl = (int) config('datagw.recipient_session_minutes', 45);
        $request->session()->put("dg_verified_{$envelope->id}", now()->addMinutes($ttl)->timestamp);
    }

    private function getVerifiedSession(Request $request, ShareEnvelope $envelope): bool
    {
        $expiresAt = $request->session()->get("dg_verified_{$envelope->id}");
        return is_int($expiresAt) && $expiresAt > now()->timestamp;
    }

    private function getSessionConsent(Request $request, ShareEnvelope $envelope): ?ConsentLog
    {
        $consentId = $request->session()->get("dg_consent_{$envelope->id}");
        if (! $consentId) {
            return null;
        }

        return ConsentLog::where('id', $consentId)
            ->where('envelope_id', $envelope->id)
            ->first();
    }
}
