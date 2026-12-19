<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'user_id',
        'label',
        'original_filename',
        'encrypted_path',
        'encryption_key_encrypted',
        'iv_nonce',
        'auth_tag',
        'mime_type',
        'file_size',
        'page_count',
        'file_sha256',
        'is_ephemeral',
    ];

    protected function casts(): array
    {
        return [
            'is_ephemeral' => 'boolean',
            'file_size' => 'integer',
            'page_count' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function envelopes(): BelongsToMany
    {
        return $this->belongsToMany(ShareEnvelope::class, 'envelope_documents', 'document_id', 'envelope_id')
            ->withPivot('download_count')
            ->withTimestamps();
    }

    public function isPdf(): bool
    {
        return $this->mime_type === 'application/pdf';
    }

    public function formattedSize(): string
    {
        $bytes = $this->file_size;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        return number_format($bytes / 1024, 1) . ' KB';
    }
}
