<div>
    <div class="max-w-[1600px] mx-auto px-6 py-8">
        
        <!-- Header Row -->
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold tracking-tight bg-gradient-to-r from-white to-slate-400 bg-clip-text text-transparent">
                Validasi HR
            </h1>
            
            @if(count($accounts) > 0)
            <button wire:click="simpanSemua" class="inline-flex items-center gap-2 bg-gradient-to-r from-indigo-500 to-blue-500 hover:from-indigo-400 hover:to-blue-400 text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-[0_0_20px_rgba(99,102,241,0.35)] hover:shadow-[0_0_28px_rgba(99,102,241,0.5)] active:scale-[0.98] transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                Simpan Validasi
            </button>
            @endif
        </div>

        @if (session()->has('message'))
            <div class="flex items-start gap-3 bg-emerald-500/[0.07] ring-1 ring-emerald-500/20 rounded-2xl px-5 py-4 mb-5">
                <svg class="w-5 h-5 text-emerald-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="text-emerald-200/90 text-sm leading-relaxed">{{ session('message') }}</p>
            </div>
        @endif
        @if (session()->has('error'))
            <div class="flex items-start gap-3 bg-rose-500/[0.07] ring-1 ring-rose-500/20 rounded-2xl px-5 py-4 mb-5">
                <svg class="w-5 h-5 text-rose-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="text-rose-200/90 text-sm leading-relaxed">{{ session('error') }}</p>
            </div>
        @endif

        <!-- Container Tabel -->
        <div class="bg-white/[0.03] ring-1 ring-white/[0.08] rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full table-fixed text-sm">
                    <thead>
                        <tr>
                            <th class="w-[20%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">NO / USERNAME</th>
                            <th class="w-[15%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">REGION</th>
                            <th class="w-[25%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">KEPUTUSAN VALIDASI</th>
                            <th class="w-[40%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">CATATAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($accounts as $index => $account)
                            <!-- Data Row -->
                            <tr wire:key="account-{{ $account->id }}" class="border-b border-white/[0.04] last:border-0 hover:bg-white/[0.03] transition-colors duration-150" 
                                x-data="{ 
                                    status: $wire.entangle('verificationsData.acc_{{ $account->id }}.status'),
                                    notes: $wire.entangle('verificationsData.acc_{{ $account->id }}.notes')
                                }">
                                <td class="px-5 py-4 align-top">
                                    <div class="text-slate-400 text-xs">{{ $loop->iteration }}</div>
                                    <div class="text-white font-medium mt-0.5">{{ $account->tiktok_username ?? '-' }}</div>
                                    @if(isset($account->is_re_raised) && $account->is_re_raised)
                                        <div class="mt-1 inline-flex items-center gap-1 bg-amber-500/10 text-amber-400 border border-amber-500/20 rounded-md px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wider w-max">
                                            Sedang Dinaikan Ulang
                                        </div>
                                    @endif
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <div class="text-sky-400 font-medium">
                                        {{ optional($account->region)->name ?? '-' }}
                                    </div>
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <div class="relative">
                                        <select x-model="status"
                                            class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full appearance-none cursor-pointer pr-10"
                                            :class="{
                                              'ring-emerald-500/40': status === 'VALID',
                                              'ring-rose-500/40': status === 'INVALID'
                                            }">
                                            <option value="PENDING" class="bg-[#13131f] text-slate-500">PENDING</option>
                                            <option value="VALID" class="bg-[#13131f]">VALID</option>
                                            <option value="INVALID" class="bg-[#13131f]">INVALID</option>
                                        </select>
                                        <!-- ikon chevron-down absolute kanan -->
                                        <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                    </div>
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <input x-model="notes" type="text" 
                                        class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full"
                                        :class="{ 'ring-rose-500/40': status === 'INVALID' }"
                                        :placeholder="status === 'INVALID' ? 'Wajib diisi untuk INVALID...' : 'Catatan (opsional)'"
                                        :required="status === 'INVALID'">
                                    <span style="display: none;" x-show="status === 'INVALID'" class="text-rose-400 text-xs mt-1.5 block">
                                        Catatan wajib diisi
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <!-- Empty State -->
                            <tr>
                                <td colspan="4" class="px-5 py-4">
                                    <div class="py-20 text-center">
                                        <div class="w-12 h-12 mx-auto mb-4 rounded-2xl bg-white/[0.04] ring-1 ring-white/[0.08] flex items-center justify-center">
                                            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                            </svg>
                                        </div>
                                        <p class="text-slate-500 text-sm">Tidak ada akun yang perlu divalidasi.</p>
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
