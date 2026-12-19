<x-layouts.app :title="'Admin Panel (UU PDP)'">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2.5">
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Admin Panel</h1>
                <x-dg.badge status="active">ZERO CONTENT ACCESS</x-dg.badge>
            </div>
            <p class="text-sm text-slate-500 mt-0.5">Kelola akun, kuota <em>unlimited</em> untuk teman/keluarga, dan statistik sistem tanpa akses ke isi dokumen pengguna.</p>
        </div>
        <span class="font-mono text-xs px-3 py-1.5 rounded-xl bg-slate-100 border border-slate-200 text-slate-700">
            MODE REGISTRASI: {{ strtoupper(config('datagw.registration_mode')) }}
        </span>
    </div>

    {{-- Privacy-by-Design Notice --}}
    <div class="mb-6 rounded-2xl bg-emerald-50/70 border border-emerald-200 px-4 py-3 text-xs text-emerald-900 flex items-center gap-3">
        <span class="font-mono font-bold px-2 py-0.5 rounded bg-emerald-600 text-white shrink-0">UU PDP</span>
        <span>Seluruh dokumen pengguna terenkripsi <strong>AES-256-GCM</strong> di storage privat. Panel admin hanya menampilkan metadata agregat &amp; manajemen akun — tidak ada tombol lihat atau unduh file milik pengguna lain.</span>
    </div>

    {{-- Aggregate Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <x-dg.card padding="p-4">
            <div class="font-mono text-[11px] text-slate-500 uppercase">Total Pengguna</div>
            <div class="mt-1 text-2xl font-extrabold text-slate-900">{{ $stats['users_count'] }}</div>
        </x-dg.card>
        <x-dg.card padding="p-4">
            <div class="font-mono text-[11px] text-slate-500 uppercase">Amplop Aktif / Total</div>
            <div class="mt-1 text-2xl font-extrabold text-slate-900">{{ $stats['envelopes_active'] }} <span class="text-sm font-normal text-slate-400">/ {{ $stats['envelopes_total'] }}</span></div>
        </x-dg.card>
        <x-dg.card padding="p-4">
            <div class="font-mono text-[11px] text-slate-500 uppercase">Dokumen Terenkripsi</div>
            <div class="mt-1 text-2xl font-extrabold text-slate-900">{{ $stats['documents_count'] }}</div>
            <div class="font-mono text-[11px] text-slate-400 mt-0.5">{{ number_format($stats['storage_bytes'] / 1048576, 2) }} MB</div>
        </x-dg.card>
        <x-dg.card padding="p-4">
            <div class="font-mono text-[11px] text-slate-500 uppercase">Total Unduhan Tercatat</div>
            <div class="mt-1 text-2xl font-extrabold text-slate-900">{{ $stats['downloads_count'] }}</div>
        </x-dg.card>
    </div>

    {{-- User Management Table --}}
    <x-dg.card padding="p-0" class="overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-sm font-bold text-slate-900">Manajemen Pengguna &amp; Kuota</h2>
            <span class="text-xs text-slate-500">Aktifkan <strong>Unlimited</strong> untuk pasangan/teman agar gratis selamanya.</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 font-mono text-[11px] uppercase text-slate-500">
                    <tr>
                        <th class="px-6 py-3">Pengguna</th>
                        <th class="px-4 py-3">Role</th>
                        <th class="px-4 py-3">Aktivitas</th>
                        <th class="px-4 py-3">Kredit</th>
                        <th class="px-6 py-3 text-right">Akses Unlimited</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($users as $u)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-slate-900">{{ $u->name }}</div>
                                <div class="font-mono text-xs text-slate-500">{{ $u->email }}</div>
                            </td>
                            <td class="px-4 py-4">
                                @if($u->id === auth()->id())
                                    <x-dg.badge status="active">ADMIN (ANDA)</x-dg.badge>
                                @else
                                    <form method="POST" action="{{ route('admin.users.role', $u) }}" class="inline-flex items-center gap-1.5">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" onchange="this.form.submit()" class="rounded-lg border border-slate-200 text-xs font-mono px-2 py-1 bg-white">
                                            <option value="user" @selected($u->role === 'user')>user</option>
                                            <option value="admin" @selected($u->role === 'admin')>admin</option>
                                        </select>
                                    </form>
                                @endif
                            </td>
                            <td class="px-4 py-4 font-mono text-xs text-slate-600">
                                {{ $u->documents_count }} dok · {{ $u->envelopes_count }} amplop
                            </td>
                            <td class="px-4 py-4">
                                <form method="POST" action="{{ route('admin.users.credits', $u) }}" class="inline-flex items-center gap-1.5">
                                    @csrf
                                    @method('PATCH')
                                    <input
                                        type="number"
                                        name="credits_balance"
                                        min="0"
                                        max="100000"
                                        value="{{ $u->credits_balance }}"
                                        class="w-20 rounded-lg border border-slate-200 px-2 py-1 text-xs font-mono text-slate-900"
                                    >
                                    <button type="submit" class="text-xs font-semibold text-slate-600 hover:text-emerald-600 cursor-pointer">Simpan</button>
                                </form>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <form method="POST" action="{{ route('admin.users.unlimited', $u) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <x-dg.button type="submit" variant="{{ $u->is_unlimited ? 'primary' : 'secondary' }}" size="sm">
                                        {{ $u->is_unlimited ? 'UNLIMITED ✓' : 'Aktifkan Unlimited' }}
                                    </x-dg.button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-dg.card>
</x-layouts.app>
