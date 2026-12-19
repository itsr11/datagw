<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DownloadLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'envelope_id',
        'consent_log_id',
        'document_id',
        'document_label_snapshot',
        'original_file_sha256',
        'watermarked_file_sha256',
        'ip_address',
        'user_agent',
        'downloaded_at',
    ];

    protected function casts(): array
    {
        return [
            'downloaded_at' => 'datetime',
        ];
    }

    public function envelope(): BelongsTo
    {
        return $this->belongsTo(ShareEnvelope::class, 'envelope_id');
    }

    public function consentLog(): BelongsTo
    {
        return $this->belongsTo(ConsentLog::class, 'consent_log_id');
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'document_id')->withTrashed();
    }
}
