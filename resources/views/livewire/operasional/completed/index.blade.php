<div>
    <div class="max-w-[1600px] mx-auto px-6 py-8">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight bg-gradient-to-r from-white to-slate-400 bg-clip-text text-transparent">
                    {{ __('Akun Selesai Diproses') }}
                </h1>
                <p class="text-xs text-slate-400 mt-1">Daftar akun yang telah selesai diproses operasional dan siap dikembalikan ke Staff.</p>
            </div>
            @if($totalCount > 0)
            <button wire:click="kembalikanSemua" wire:loading.attr="disabled" class="inline-flex items-center gap-2 bg-gradient-to-r from-indigo-500 to-blue-500 hover:from-indigo-400 hover:to-blue-400 text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-[0_0_20px_rgba(99,102,241,0.35)] hover:shadow-[0_0_28px_rgba(99,102,241,0.5)] active:scale-[0.98] transition-all duration-200 disabled:opacity-50">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path></svg>
                Kembalikan Semua ke Staff
            </button>
            @endif
        </div>

        @if (session()->has('message'))
            <div class="flex items-start gap-3 bg-emerald-500/[0.07] ring-1 ring-emerald-500/20 rounded-2xl px-5 py-4 mb-5">
                <svg class="w-5 h-5 text-emerald-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <p class="text-emerald-200/90 text-sm leading-relaxed">{{ session('message') }}</p>
            </div>
        @endif

        <div class="bg-white/[0.03] ring-1 ring-white/[0.08] rounded-2xl overflow-hidden">
            <!-- Table Action Bar (Pencarian & Counter) -->
            <div class="flex flex-col sm:flex-row justify-between items-center px-5 py-4 border-b border-white/[0.06] bg-white/[0.02] gap-4">
                <div class="w-full sm:w-96 relative">
                    <svg class="w-4 h-4 text-slate-500 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari username, region, periode..." class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl pl-10 pr-9 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 w-full transition-all">
                    @if(!empty($search))
                        <button wire:click="$set('search', '')" title="Hapus pencarian" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    @endif
                </div>

                <div class="text-xs text-slate-400 font-medium">
                    @if(!empty($search))
                        Menampilkan <span class="text-indigo-400 font-semibold">{{ count($processes) }}</span> dari <span class="text-slate-300 font-semibold">{{ $totalCount }}</span> akun
                    @else
                        Total: <span class="text-indigo-400 font-semibold">{{ $totalCount }}</span> Akun Selesai
                    @endif
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm min-w-[1000px]">
                    <thead>
                        <tr>
                            <th class="w-[15%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">TANGGAL SELESAI</th>
                            <th class="w-[15%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">NO / REGION</th>
                            <th class="w-[20%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">USERNAME TIKTOK</th>
                            <th class="w-[15%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">FOLLOWER</th>
                            <th class="w-[20%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">PERIODE</th>
                            <th class="w-[15%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($processes as $process)
                            <tr wire:key="process-{{ $process->id }}" class="border-b border-white/[0.04] last:border-0 hover:bg-white/[0.03] transition-colors duration-150">
                                <td class="px-5 py-4 align-top">
                                    <div class="text-slate-300">{{ $process->completed_at ? $process->completed_at->format('d M Y H:i') : '-' }}</div>
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <div class="text-slate-400 font-medium">{{ $loop->iteration }}</div>
                                    <div class="text-sky-400 text-xs mt-1">{{ optional($process->account?->region)->name ?? '-' }}</div>
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <div class="text-white font-medium">{{ $process->account?->tiktok_username ?? '-' }}</div>
                                    @if(isset($process->account) && $process->account->is_re_raised)
                                        <div class="mt-1 inline-flex items-center gap-1 bg-amber-500/10 text-amber-400 border border-amber-500/20 rounded-md px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wider w-max">
                                            Sedang Dinaikan Ulang
                                        </div>
                                    @endif
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <div class="text-white font-medium">{{ $process->follower }}</div>
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <div class="text-slate-300">{{ $process->period }}</div>
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <div class="flex flex-col gap-3">
                                        <label class="inline-flex items-center cursor-pointer group">
                                            <div class="relative flex items-center justify-center">
                                                <input type="checkbox" wire:model.live="isAdvertised.{{ $process->account_id }}" class="peer w-4 h-4 rounded border-white/20 bg-white/5 accent-indigo-500 focus:ring-indigo-500/50 cursor-pointer appearance-none transition-all checked:bg-emerald-500 checked:border-emerald-500">
                                                <svg class="absolute w-3 h-3 text-white opacity-0 peer-checked:opacity-100 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                            </div>
                                            <span class="ml-2 text-xs text-slate-300 group-hover:text-slate-200 transition-colors">Sudah Iklan</span>
                                        </label>
                                        
                                        <label class="inline-flex items-center cursor-pointer group">
                                            <div class="relative flex items-center justify-center">
                                                <input type="checkbox" wire:model="returnCategories.{{ $process->id }}" class="peer w-4 h-4 rounded border-white/20 bg-white/5 accent-indigo-500 focus:ring-indigo-500/50 cursor-pointer appearance-none transition-all checked:bg-indigo-500 checked:border-indigo-500">
                                                <svg class="absolute w-3 h-3 text-white opacity-0 peer-checked:opacity-100 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                            </div>
                                            <span class="ml-2 text-xs text-slate-300 group-hover:text-slate-200 transition-colors">Sudah Kerkun</span>
                                        </label>
                                        
                                        <button wire:click="kembalikan({{ $process->id }})" class="w-full mt-2 inline-flex items-center justify-center gap-1.5 bg-white/[0.06] hover:bg-white/[0.1] text-slate-200 ring-1 ring-white/10 text-xs font-medium px-3 py-1.5 rounded-lg active:scale-[0.98] transition-all duration-200">
                                            Kembalikan
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-4">
                                    <div class="py-16 text-center">
                                        <div class="w-12 h-12 mx-auto mb-4 rounded-2xl bg-white/[0.04] ring-1 ring-white/[0.08] flex items-center justify-center">
                                            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        </div>
                                        <p class="text-slate-500 text-sm font-medium">
                                            @if(!empty($search))
                                                Tidak ada akun yang sesuai dengan pencarian "{{ $search }}".
                                            @else
                                                Tidak ada akun yang selesai diproses.
                                            @endif
                                        </p>
                                        @if(!empty($search))
                                            <button wire:click="$set('search', '')" class="mt-3 inline-flex items-center gap-1.5 text-xs text-indigo-400 hover:text-indigo-300 font-medium transition-colors">
                                                Reset Pencarian
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
