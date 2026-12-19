<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShareEnvelope extends Model
{
    use HasUuids;

    public const STATUS_ACTIVE = 'active';
    public const STATUS_REVOKED = 'revoked';
    public const STATUS_EXPIRED = 'expired';
    public const STATUS_EXHAUSTED = 'exhausted';
    public const STATUS_LOCKED = 'locked';

    protected $fillable = [
        'user_id',
        'token_hash',
        'magic_token_hash',
        'magic_token_expires_at',
        'magic_token_used_at',
        'recipient_email',
        'event_name',
        'expires_at',
        'max_downloads_per_doc',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'magic_token_expires_at' => 'datetime',
            'magic_token_used_at' => 'datetime',
            'max_downloads_per_doc' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function documents(): BelongsToMany
    {
        return $this->belongsToMany(Document::class, 'envelope_documents', 'envelope_id', 'document_id')
            ->withPivot('download_count')
            ->withTimestamps();
    }

    public function otpVerifications(): HasMany
    {
        return $this->hasMany(OtpVerification::class, 'envelope_id');
    }

    public function consentLogs(): HasMany
    {
        return $this->hasMany(ConsentLog::class, 'envelope_id');
    }

    public function downloadLogs(): HasMany
    {
        return $this->hasMany(DownloadLog::class, 'envelope_id');
    }

    public function isAccessible(): bool
    {
        if ($this->status !== self::STATUS_ACTIVE) {
            return false;
        }

        if ($this->expires_at->isPast()) {
            $this->update(['status' => self::STATUS_EXPIRED]);
            return false;
        }

        return true;
    }

    public function hasAnyDownloads(): bool
    {
        return $this->downloadLogs()->exists();
    }

    public function checkAndMarkExhausted(): void
    {
        $docs = $this->documents()->get();
        if ($docs->isEmpty()) {
            return;
        }

        $allExhausted = $docs->every(
            fn (Document $doc) => (int) $doc->pivot->download_count >= (int) $this->max_downloads_per_doc
        );

        if ($allExhausted && $this->status === self::STATUS_ACTIVE) {
            $this->update(['status' => self::STATUS_EXHAUSTED]);
        }
    }
}
