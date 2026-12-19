<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeAdminCommand extends Command
{
    protected $signature = 'datagw:make-admin {email? : Email akun yang akan dibuat atau dipromosikan}';
    protected $description = 'Buat atau promosikan akun menjadi Admin (UNLIMITED) secara aman tanpa hardcode di seeder.';

    public function handle(): int
    {
        $email = strtolower(trim((string) ($this->argument('email') ?? $this->ask('Alamat email admin'))));

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Format email tidak valid.');
            return self::FAILURE;
        }

        $user = User::where('email', $email)->first();

        if ($user) {
            $user->update([
                'role' => 'admin',
                'is_unlimited' => true,
            ]);

            if ($this->confirm('Ingin mengatur ulang password akun ini?', false)) {
                $password = $this->secret('Password baru (min. 8 karakter)');
                if (strlen((string) $password) < 8) {
                    $this->error('Password minimal 8 karakter.');
                    return self::FAILURE;
                }
                $user->update(['password' => $password]);
            }

            $this->info("Akun {$email} berhasil dipromosikan menjadi ADMIN (UNLIMITED).");
            return self::SUCCESS;
        }

        $name = (string) $this->ask('Nama lengkap', explode('@', $email)[0]);
        $password = $this->secret('Password (kosongkan jika hanya login via Google OAuth)');

        if ($password !== null && $password !== '' && strlen($password) < 8) {
            $this->error('Password minimal 8 karakter.');
            return self::FAILURE;
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => ($password === '' ? null : $password),
            'role' => 'admin',
            'credits_balance' => 999,
            'is_unlimited' => true,
            'email_verified_at' => now(),
        ]);

        $this->info("Akun admin {$email} berhasil dibuat (UNLIMITED).");
        return self::SUCCESS;
    }
}
