<?php

namespace App\Http\Controllers;

use App\Mail\EnvelopeInvitationMail;
use App\Models\ShareEnvelope;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class EnvelopeController extends Controller
{
    public function index(Request $request): View
    {
        $envelopes = $request->user()
            ->envelopes()
            ->withCount(['documents', 'downloadLogs'])
            ->latest()
            ->get();

        // Sync any newly expired envelopes for accurate UI display
        foreach ($envelopes as $envelope) {
            if ($envelope->status === ShareEnvelope::STATUS_ACTIVE && $envelope->expires_at->isPast()) {
                $envelope->update(['status' => ShareEnvelope::STATUS_EXPIRED]);
            }
        }

        return view('envelopes.index', compact('envelopes'));
    }

    public function create(Request $request): View
    {
        $documents = $request->user()
            ->documents()
            ->latest()
            ->get();

        return view('envelopes.create', compact('documents'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'recipient_email' => ['required', 'email', 'max:255'],
            'event_name' => ['required', 'string', 'max:160'],
            'expiry_hours' => ['required', 'integer', 'min:1', 'max:720'],
            'max_downloads_per_doc' => ['required', 'integer', 'min:1', 'max:20'],
            'document_ids' => ['required', 'array', 'min:1'],
            'document_ids.*' => ['uuid'],
            'send_email_invite' => ['nullable', 'boolean'],
        ]);

        // Ensure all selected documents belong to the current user
        $ownedDocIds = $request->user()
            ->documents()
            ->whereIn('id', $validated['document_ids'])
            ->pluck('id')
            ->all();

        if (count($ownedDocIds) !== count($validated['document_ids'])) {
            return back()->withErrors(['document_ids' => 'Satu atau lebih dokumen tidak valid.']);
        }

        // 128-bit cryptographically secure random tokens (stored only as SHA-256 hashes)
        $plainToken = bin2hex(random_bytes(16));
        $sendEmail = $request->boolean('send_email_invite', true);
        $plainMagicToken = $sendEmail ? bin2hex(random_bytes(20)) : null;

        $envelope = ShareEnvelope::create([
            'user_id' => $request->user()->id,
            'token_hash' => hash('sha256', $plainToken),
            'magic_token_hash' => $plainMagicToken ? hash('sha256', $plainMagicToken) : null,
            'magic_token_expires_at' => $plainMagicToken
                ? now()->addMinutes((int) config('datagw.magic_link_expiry_minutes', 30))
                : null,
            'recipient_email' => strtolower(trim($validated['recipient_email'])),
            'event_name' => trim($validated['event_name']),
            'expires_at' => now()->addHours((int) $validated['expiry_hours']),
            'max_downloads_per_doc' => (int) $validated['max_downloads_per_doc'],
            'status' => ShareEnvelope::STATUS_ACTIVE,
        ]);

        $envelope->documents()->attach($ownedDocIds);

        $publicUrl = route('recipient.show', ['token' => $plainToken]);

        if ($sendEmail && $plainMagicToken) {
            $magicUrl = route('recipient.magic', ['magicToken' => $plainMagicToken]);
            Mail::to($envelope->recipient_email)->send(
                new EnvelopeInvitationMail($envelope, $magicUrl, $publicUrl)
            );
        }

        return redirect()
            ->route('envelopes.show', $envelope)
            ->with('share_url', $publicUrl)
            ->with('success', 'Amplop berbagi berhasil dibuat! Salin tautan di bawah untuk dikirim via WhatsApp.');
    }

    public function show(Request $request, ShareEnvelope $envelope): View
    {
        abort_unless($envelope->user_id === $request->user()->id, 403);

        $envelope->load([
            'documents' => fn ($q) => $q->withTrashed(),
            'consentLogs' => fn ($q) => $q->latest('consented_at'),
            'downloadLogs' => fn ($q) => $q->latest('downloaded_at'),
        ]);

        return view('envelopes.show', compact('envelope'));
    }

    public function updateRecipient(Request $request, ShareEnvelope $envelope): RedirectResponse
    {
        abort_unless($envelope->user_id === $request->user()->id, 403);

        if ($envelope->status !== ShareEnvelope::STATUS_ACTIVE || $envelope->hasAnyDownloads()) {
            return back()->with('error', 'Email penerima hanya dapat diubah selama amplop aktif dan belum pernah diunduh.');
        }

        $validated = $request->validate([
            'recipient_email' => ['required', 'email', 'max:255'],
        ]);

        $envelope->update([
            'recipient_email' => strtolower(trim($validated['recipient_email'])),
            'magic_token_hash' => null,
            'magic_token_expires_at' => null,
        ]);

        // Invalidate any previous OTPs for the old email
        $envelope->otpVerifications()->delete();

        return back()->with('success', 'Alamat email penerima berhasil diperbarui.');
    }

    public function revoke(Request $request, ShareEnvelope $envelope): RedirectResponse
    {
        abort_unless($envelope->user_id === $request->user()->id, 403);

        $envelope->update([
            'status' => ShareEnvelope::STATUS_REVOKED,
            'magic_token_hash' => null,
        ]);

        return back()->with('success', 'Akses amplop berhasil dicabut secara instan.');
    }
}
