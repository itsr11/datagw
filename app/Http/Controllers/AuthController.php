<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau kata sandi tidak sesuai.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function showRegister(): View|RedirectResponse
    {
        if (config('datagw.registration_mode') === 'closed') {
            return redirect()->route('login')->with('error', 'Pendaftaran akun baru sedang ditutup pada server ini.');
        }

        return view('auth.register', [
            'inviteOnly' => config('datagw.registration_mode') === 'invite_only',
        ]);
    }

    public function register(Request $request): RedirectResponse
    {
        $mode = config('datagw.registration_mode', 'open');
        if ($mode === 'closed') {
            abort(403, 'Pendaftaran ditutup.');
        }

        $rules = [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ];

        if ($mode === 'invite_only') {
            $rules['invite_code'] = ['required', 'string'];
        }

        $validated = $request->validate($rules);

        if ($mode === 'invite_only' && $validated['invite_code'] !== config('datagw.invite_code')) {
            return back()
                ->withInput($request->only('name', 'email'))
                ->withErrors(['invite_code' => 'Kode undangan tidak valid.']);
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'password' => $validated['password'],
            'role' => User::count() === 0 ? 'admin' : 'user',
            'credits_balance' => (int) config('datagw.free_monthly_envelopes', 5),
            'is_unlimited' => User::count() === 0,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Akun berhasil dibuat. Selamat datang di ' . config('datagw.app_name') . '!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
