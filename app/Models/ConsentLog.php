<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ConsentLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'envelope_id',
        'recipient_email',
        'purpose_text',
        'retention_days',
        'consent_version',
        'ip_address',
        'user_agent',
        'payload_sha256',
        'retention_reminder_sent_at',
        'consented_at',
    ];

    protected function casts(): array
    {
        return [
            'retention_days' => 'integer',
            'retention_reminder_sent_at' => 'datetime',
            'consented_at' => 'datetime',
        ];
    }

    public function envelope(): BelongsTo
    {
        return $this->belongsTo(ShareEnvelope::class, 'envelope_id');
    }

    public function downloadLogs(): HasMany
    {
        return $this->hasMany(DownloadLog::class, 'consent_log_id');
    }

    public function retentionLabel(): string
    {
        $options = config('datagw.retention_options', []);
        return $options[$this->retention_days] ?? "{$this->retention_days} hari";
    }
}
