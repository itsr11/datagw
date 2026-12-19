<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        if (! config('services.google.client_id') || ! config('services.google.client_secret')) {
            return redirect()
                ->route('login')
                ->with('error', 'Login dengan Google belum dikonfigurasi (isi GOOGLE_CLIENT_ID & GOOGLE_CLIENT_SECRET di .env).');
        }

        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        if (! config('services.google.client_id') || ! config('services.google.client_secret')) {
            return redirect()->route('login')->with('error', 'Login dengan Google belum dikonfigurasi.');
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            Log::warning('Google OAuth callback failed', ['message' => $e->getMessage()]);
            return redirect()
                ->route('login')
                ->with('error', 'Gagal memverifikasi akun Google. Silakan coba lagi.');
        }

        $email = strtolower(trim((string) $googleUser->getEmail()));
        $googleId = (string) $googleUser->getId();

        if ($email === '' || $googleId === '') {
            return redirect()->route('login')->with('error', 'Akun Google tidak menyertakan alamat email yang valid.');
        }

        $user = User::where('google_id', $googleId)
            ->orWhere('email', $email)
            ->first();

        if ($user) {
            // Link Google account to existing user cleanly
            $user->update([
                'google_id' => $googleId,
                'avatar_url' => $googleUser->getAvatar() ?: $user->avatar_url,
                'email_verified_at' => $user->email_verified_at ?? now(),
            ]);
        } else {
            // Respect server registration policy (open vs invite_only / closed)
            $mode = config('datagw.registration_mode', 'open');
            if ($mode !== 'open') {
                return redirect()
                    ->route('login')
                    ->with('error', 'Pendaftaran akun baru melalui Google hanya tersedia saat mode registrasi terbuka.');
            }

            $isFirstUser = User::count() === 0;
            $user = User::create([
                'name' => $googleUser->getName() ?: explode('@', $email)[0],
                'email' => $email,
                'google_id' => $googleId,
                'avatar_url' => $googleUser->getAvatar(),
                'password' => null,
                'email_verified_at' => now(),
                'role' => $isFirstUser ? 'admin' : 'user',
                'credits_balance' => (int) config('datagw.free_monthly_envelopes', 5),
                'is_unlimited' => $isFirstUser,
            ]);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }
}
