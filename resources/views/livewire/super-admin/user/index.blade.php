<div>
    <div class="max-w-[1600px] mx-auto px-6 py-8">
        
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold tracking-tight bg-gradient-to-r from-white to-slate-400 bg-clip-text text-transparent">
                {{ __('Manajemen Pengguna') }}
            </h1>
        </div>

        @if (session()->has('message'))
            <div class="flex items-start gap-3 bg-emerald-500/[0.07] ring-1 ring-emerald-500/20 rounded-2xl px-5 py-4 mb-5">
                <svg class="w-5 h-5 text-emerald-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <p class="text-emerald-200/90 text-sm leading-relaxed">{{ session('message') }}</p>
            </div>
        @endif

        @if (session()->has('error'))
            <div class="flex items-start gap-3 bg-rose-500/[0.07] ring-1 ring-rose-500/20 rounded-2xl px-5 py-4 mb-5">
                <svg class="w-5 h-5 text-rose-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                <p class="text-rose-200/90 text-sm leading-relaxed">{{ session('error') }}</p>
            </div>
        @endif

        <!-- Card Form Tambah/Edit -->
        @if($showForm)
        <div class="bg-white/[0.04] backdrop-blur-sm ring-1 ring-white/[0.08] rounded-2xl p-6 mb-6">
            <h3 class="text-white font-semibold text-base mb-6">{{ $userId ? 'Edit Pegawai' : 'Tambah Pegawai Baru' }}</h3>
            <form wire:submit.prevent="save">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Nama Lengkap</label>
                        <input wire:model="name" type="text" class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all w-full">
                        @error('name') <span class="text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Email</label>
                        <input wire:model="email" type="email" class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all w-full">
                        @error('email') <span class="text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Password {!! $userId ? '<span class="text-slate-500">(Kosongkan jika tidak ingin diubah)</span>' : '<span class="text-rose-400">*</span>' !!}</label>
                        <input wire:model="password" type="password" class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all w-full">
                        @error('password') <span class="text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Jabatan (Role) <span class="text-rose-400">*</span></label>
                        <div class="relative">
                            <select wire:model="role" class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all w-full appearance-none pr-10 cursor-pointer">
                                <option value="" class="bg-[#13131f] text-slate-500">Pilih Jabatan</option>
                                @foreach($roles as $r)
                                    <option value="{{ $r->name }}" class="bg-[#13131f] text-white">{{ strtoupper(str_replace('_', ' ', $r->name)) }}</option>
                                @endforeach
                            </select>
                            <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                        @error('role') <span class="text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" wire:click="toggleForm" class="inline-flex items-center justify-center gap-2 bg-white/[0.06] hover:bg-white/[0.1] text-slate-300 ring-1 ring-white/10 text-sm font-medium px-4 py-2.5 rounded-xl transition-all">Batal</button>
                    <button type="submit" class="inline-flex items-center gap-2 bg-gradient-to-r from-indigo-500 to-blue-500 hover:from-indigo-400 hover:to-blue-400 text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-[0_0_20px_rgba(99,102,241,0.35)] hover:shadow-[0_0_28px_rgba(99,102,241,0.5)] active:scale-[0.98] transition-all duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Simpan Data
                    </button>
                </div>
            </form>
        </div>
        @endif

        <!-- Container Tabel -->
        <div class="bg-white/[0.03] ring-1 ring-white/[0.08] rounded-2xl overflow-hidden">
            <!-- Table Action Bar -->
            <div class="flex flex-col sm:flex-row justify-between items-center px-5 py-4 border-b border-white/[0.06] bg-white/[0.02] gap-4">
                <div class="w-full sm:w-80 relative">
                    <svg class="w-4 h-4 text-slate-500 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari nama atau email..." class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl pl-10 pr-4 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 w-full transition-all">
                </div>
                <button wire:click="toggleForm" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-gradient-to-r from-indigo-500 to-blue-500 hover:from-indigo-400 hover:to-blue-400 text-white text-sm font-semibold px-4 py-2 rounded-xl shadow-[0_0_20px_rgba(99,102,241,0.35)] hover:shadow-[0_0_28px_rgba(99,102,241,0.5)] active:scale-[0.98] transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Pegawai
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm min-w-[800px]">
                    <thead>
                        <tr>
                            <th class="w-[5%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">NO</th>
                            <th class="w-[30%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">NAMA & EMAIL</th>
                            <th class="w-[30%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">JABATAN (ROLE)</th>
                            <th class="w-[20%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">TERDAFTAR SEJAK</th>
                            <th class="w-[15%] px-5 py-3.5 text-right text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr wire:key="user-{{ $user->id }}" class="border-b border-white/[0.04] last:border-0 hover:bg-white/[0.03] transition-colors duration-150">
                                <td class="px-5 py-4 align-top">
                                    <div class="text-slate-400 font-medium">{{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}</div>
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <div class="text-white font-medium">{{ $user->name }}</div>
                                    <div class="text-slate-400 text-xs font-mono mt-1">{{ $user->email }}</div>
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($user->roles as $role)
                                            @php
                                                $roleName = strtoupper(str_replace('_', ' ', $role->name));
                                                $badgeClass = match($role->name) {
                                                    'super_admin' => 'bg-violet-500/10 text-violet-400 ring-violet-500/20',
                                                    'hr' => 'bg-emerald-500/10 text-emerald-400 ring-emerald-500/20',
                                                    'operasional' => 'bg-blue-500/10 text-blue-400 ring-blue-500/20',
                                                    'staff' => 'bg-indigo-500/10 text-indigo-400 ring-indigo-500/20',
                                                    default => 'bg-slate-500/10 text-slate-400 ring-slate-500/20'
                                                };
                                            @endphp
                                            <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-semibold ring-1 {{ $badgeClass }}">
                                                {{ $roleName }}
                                            </span>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <div class="text-slate-300">{{ $user->created_at->format('d M Y') }}</div>
                                </td>
                                <td class="px-5 py-4 align-top text-right">
                                    <div class="flex items-center justify-end gap-3">
                                        <button wire:click="edit({{ $user->id }})" class="text-indigo-400 hover:text-indigo-300 text-xs font-medium transition-colors">Edit</button>
                                        @if($user->id !== auth()->id())
                                            <button wire:click="delete({{ $user->id }})" onclick="return confirm('Apakah Anda yakin ingin menghapus akun pegawai ini?')" class="text-rose-400 hover:text-rose-300 text-xs font-medium transition-colors">Hapus</button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-4">
                                    <div class="py-16 text-center">
                                        <div class="w-12 h-12 mx-auto mb-4 rounded-2xl bg-white/[0.04] ring-1 ring-white/[0.08] flex items-center justify-center">
                                            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                        </div>
                                        <p class="text-slate-500 text-sm font-medium">Belum ada data pengguna ditemukan.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($users->hasPages())
            <div class="px-5 py-4 border-t border-white/[0.06]">
                {{ $users->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
