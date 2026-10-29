<div>
    <div class="max-w-[1600px] mx-auto px-6 py-8">
        
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight bg-gradient-to-r from-white to-slate-400 bg-clip-text text-transparent">
                    {{ __('Manajemen Region / Negara') }}
                </h1>
                <p class="text-xs text-slate-400 mt-1">Kelola data negara dan region untuk distribusi akun & device</p>
            </div>
            
            <button wire:click="toggleForm" class="inline-flex items-center gap-2 bg-gradient-to-r from-indigo-500 to-blue-500 hover:from-indigo-400 hover:to-blue-400 text-white text-sm font-semibold px-4 py-2 rounded-xl shadow-[0_0_20px_rgba(99,102,241,0.35)] hover:shadow-[0_0_28px_rgba(99,102,241,0.5)] active:scale-[0.98] transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Region
            </button>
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
            <h3 class="text-white font-semibold text-base mb-6">{{ $regionId ? 'Edit Region' : 'Tambah Region Baru' }}</h3>
            <form wire:submit.prevent="save">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div>
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Nama Region / Negara <span class="text-rose-400">*</span></label>
                        <input wire:model="name" type="text" placeholder="Contoh: Indonesia, United States" class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all w-full">
                        @error('name') <span class="text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Kode Negara / Singkatan <span class="text-slate-500">(Opsional)</span></label>
                        <input wire:model="code" type="text" placeholder="Contoh: ID, US, MY, PH" maxlength="10" class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white uppercase placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all w-full">
                        @error('code') <span class="text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Status <span class="text-rose-400">*</span></label>
                        <div class="relative">
                            <select wire:model="status" class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all w-full appearance-none pr-10 cursor-pointer">
                                <option value="ACTIVE" class="bg-[#13131f] text-emerald-400">AKTIF (ACTIVE)</option>
                                <option value="INACTIVE" class="bg-[#13131f] text-slate-400">NONAKTIF (INACTIVE)</option>
                            </select>
                            <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                        @error('status') <span class="text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" wire:click="toggleForm" class="inline-flex items-center justify-center gap-2 bg-white/[0.06] hover:bg-white/[0.1] text-slate-300 ring-1 ring-white/10 text-sm font-medium px-4 py-2.5 rounded-xl transition-all">Batal</button>
                    <button type="submit" class="inline-flex items-center gap-2 bg-gradient-to-r from-indigo-500 to-blue-500 hover:from-indigo-400 hover:to-blue-400 text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-[0_0_20px_rgba(99,102,241,0.35)] hover:shadow-[0_0_28px_rgba(99,102,241,0.5)] active:scale-[0.98] transition-all duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Simpan Region
                    </button>
                </div>
            </form>
        </div>
        @endif

        <!-- Container Tabel -->
        <div class="bg-white/[0.03] ring-1 ring-white/[0.08] rounded-2xl overflow-hidden">
            <!-- Table Action Bar -->
            <div class="flex flex-col sm:flex-row justify-between items-center px-5 py-4 border-b border-white/[0.06] bg-white/[0.02] gap-4">
                <div class="flex flex-col sm:flex-row items-center gap-3 w-full sm:w-auto">
                    <div class="w-full sm:w-80 relative">
                        <svg class="w-4 h-4 text-slate-500 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari nama atau kode region..." class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl pl-10 pr-4 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 w-full transition-all">
                    </div>

                    <div class="w-full sm:w-44 relative">
                        <select wire:model.live="statusFilter" class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2 text-sm text-white focus:outline-none focus:ring-2 focus:ring-indigo-500/40 w-full appearance-none pr-8 cursor-pointer">
                            <option value="" class="bg-[#13131f] text-slate-400">Semua Status</option>
                            <option value="ACTIVE" class="bg-[#13131f] text-emerald-400">Hanya Aktif</option>
                            <option value="INACTIVE" class="bg-[#13131f] text-slate-400">Hanya Nonaktif</option>
                        </select>
                        <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>

                <div class="text-xs text-slate-500 font-medium">
                    Total: <span class="text-indigo-400 font-semibold">{{ $regions->total() }}</span> Region
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm min-w-[700px]">
                    <thead>
                        <tr>
                            <th class="w-[6%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">NO</th>
                            <th class="w-[34%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">NAMA & KODE REGION</th>
                            <th class="w-[15%] px-5 py-3.5 text-center text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">TOTAL AKUN</th>
                            <th class="w-[15%] px-5 py-3.5 text-center text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">TOTAL DEVICE</th>
                            <th class="w-[15%] px-5 py-3.5 text-center text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">STATUS</th>
                            <th class="w-[15%] px-5 py-3.5 text-right text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($regions as $region)
                            <tr wire:key="region-{{ $region->id }}" class="border-b border-white/[0.04] last:border-0 hover:bg-white/[0.03] transition-colors duration-150">
                                <td class="px-5 py-4 align-middle">
                                    <div class="text-slate-400 font-medium">{{ ($regions->currentPage() - 1) * $regions->perPage() + $loop->iteration }}</div>
                                </td>
                                <td class="px-5 py-4 align-middle">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-sky-500/10 ring-1 ring-sky-500/20 flex items-center justify-center text-sky-400 font-bold text-xs">
                                            {{ $region->code ?: substr($region->name, 0, 2) }}
                                        </div>
                                        <div>
                                            <div class="text-white font-medium text-sm">{{ $region->name }}</div>
                                            <div class="text-slate-400 text-xs font-mono">Kode: {{ $region->code ?: '-' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 align-middle text-center">
                                    <span class="inline-flex items-center rounded-lg px-2.5 py-1 text-xs font-semibold ring-1 {{ $region->accounts_count > 0 ? 'bg-indigo-500/10 text-indigo-400 ring-indigo-500/20' : 'bg-slate-500/10 text-slate-400 ring-slate-500/20' }}">
                                        {{ $region->accounts_count }} Akun
                                    </span>
                                </td>
                                <td class="px-5 py-4 align-middle text-center">
                                    <span class="inline-flex items-center rounded-lg px-2.5 py-1 text-xs font-semibold ring-1 {{ $region->devices_count > 0 ? 'bg-sky-500/10 text-sky-400 ring-sky-500/20' : 'bg-slate-500/10 text-slate-400 ring-slate-500/20' }}">
                                        {{ $region->devices_count }} Device
                                    </span>
                                </td>
                                <td class="px-5 py-4 align-middle text-center">
                                    <button wire:click="toggleStatus({{ $region->id }})" title="Klik untuk ubah status" class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium ring-1 transition-all {{ $region->status === 'ACTIVE' ? 'bg-emerald-500/10 text-emerald-400 ring-emerald-500/20 hover:bg-emerald-500/20' : 'bg-slate-500/10 text-slate-400 ring-slate-500/20 hover:bg-slate-500/20' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $region->status === 'ACTIVE' ? 'bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.8)]' : 'bg-slate-500' }}"></span>
                                        {{ $region->status === 'ACTIVE' ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </td>
                                <td class="px-5 py-4 align-middle text-right">
                                    <div class="flex items-center justify-end gap-3">
                                        <button wire:click="edit({{ $region->id }})" class="text-indigo-400 hover:text-indigo-300 text-xs font-medium transition-colors">Edit</button>
                                        <button wire:click="delete({{ $region->id }})" onclick="return confirm('Apakah Anda yakin ingin menghapus region {{ $region->name }}?')" class="text-rose-400 hover:text-rose-300 text-xs font-medium transition-colors">Hapus</button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-4">
                                    <div class="py-16 text-center">
                                        <div class="w-12 h-12 mx-auto mb-4 rounded-2xl bg-white/[0.04] ring-1 ring-white/[0.08] flex items-center justify-center">
                                            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        </div>
                                        <p class="text-slate-500 text-sm font-medium">Belum ada data region ditemukan.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($regions->hasPages())
            <div class="px-5 py-4 border-t border-white/[0.06]">
                {{ $regions->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
