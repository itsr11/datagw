<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DownloadLog;
use App\Models\ShareEnvelope;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Privacy-by-Design Admin Dashboard (UU PDP):
     * Only exposes aggregate metrics and account management—never decrypted document contents.
     */
    public function index(): View
    {
        $stats = [
            'users_count' => User::count(),
            'envelopes_active' => ShareEnvelope::where('status', ShareEnvelope::STATUS_ACTIVE)->count(),
            'envelopes_total' => ShareEnvelope::count(),
            'documents_count' => Document::count(),
            'storage_bytes' => (int) Document::sum('file_size'),
            'downloads_count' => DownloadLog::count(),
        ];

        $users = User::withCount(['documents', 'envelopes'])
            ->latest()
            ->get();

        return view('admin.index', compact('stats', 'users'));
    }

    public function toggleUnlimited(User $user): RedirectResponse
    {
        $user->update([
            'is_unlimited' => ! $user->is_unlimited,
        ]);

        $status = $user->is_unlimited ? 'diaktifkan (Gratis Tanpa Batas)' : 'dinonaktifkan';

        return back()->with('success', "Status UNLIMITED untuk {$user->email} berhasil {$status}.");
    }

    public function updateCredits(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'credits_balance' => ['required', 'integer', 'min:0', 'max:100000'],
        ]);

        $user->update([
            'credits_balance' => (int) $validated['credits_balance'],
        ]);

        return back()->with('success', "Kredit untuk {$user->email} diperbarui menjadi {$user->credits_balance}.");
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri.');
        }

        $validated = $request->validate([
            'role' => ['required', 'in:user,admin'],
        ]);

        $user->update(['role' => $validated['role']]);

        return back()->with('success', "Role {$user->email} diubah menjadi {$validated['role']}.");
    }
}
