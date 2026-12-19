<?php

namespace App\Console\Commands;

use App\Models\Document;
use App\Models\ShareEnvelope;
use App\Services\DocumentEncryptionService;
use Illuminate\Console\Command;

class PurgeExpiredEnvelopesCommand extends Command
{
    protected $signature = 'datagw:purge-expired';
    protected $description = 'Tandai amplop kedaluwarsa dan hapus permanen dokumen ephemeral yang tidak lagi aktif.';

    public function handle(DocumentEncryptionService $encryptionService): int
    {
        // 1. Mark expired envelopes
        $expiredCount = ShareEnvelope::where('status', ShareEnvelope::STATUS_ACTIVE)
            ->where('expires_at', '<=', now())
            ->update(['status' => ShareEnvelope::STATUS_EXPIRED]);

        // 2. Purge ephemeral documents that have no remaining active envelopes
        $ephemeralDocs = Document::where('is_ephemeral', true)
            ->whereHas('envelopes')
            ->whereDoesntHave('envelopes', function ($query) {
                $query->where('status', ShareEnvelope::STATUS_ACTIVE)
                    ->where('expires_at', '>', now());
            })
            ->get();

        $purgedDocs = 0;
        foreach ($ephemeralDocs as $doc) {
            $encryptionService->purgeDocument($doc);
            $purgedDocs++;
        }

        $this->info("Expired envelopes updated: {$expiredCount}. Ephemeral documents purged: {$purgedDocs}.");

        return self::SUCCESS;
    }
}
