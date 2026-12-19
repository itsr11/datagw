<?php

namespace App\Console\Commands;

use App\Mail\RetentionReminderMail;
use App\Models\ConsentLog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendRetentionRemindersCommand extends Command
{
    protected $signature = 'datagw:send-retention-reminders';
    protected $description = 'Kirim email pengingat hapus data kepada penerima yang mencapai tenggat komitmen retensi UU PDP.';

    public function handle(): int
    {
        $dueLogs = ConsentLog::whereNull('retention_reminder_sent_at')
            ->where('retention_days', '>', 0)
            ->get()
            ->filter(fn (ConsentLog $log) => $log->consented_at->copy()->addDays($log->retention_days)->isPast());

        $sent = 0;
        foreach ($dueLogs as $log) {
            Mail::to($log->recipient_email)->send(new RetentionReminderMail($log));
            $log->update(['retention_reminder_sent_at' => now()]);
            $sent++;
        }

        $this->info("Retention reminder emails sent: {$sent}.");

        return self::SUCCESS;
    }
}
