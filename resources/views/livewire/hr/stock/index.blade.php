<div>
    <div class="max-w-[1600px] mx-auto px-6 py-8">
        
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold tracking-tight bg-gradient-to-r from-white to-slate-400 bg-clip-text text-transparent">
                {{ __('Stok Akun (Cek & Validasi HR)') }}
            </h1>
            @if(count($accounts) > 0)
            <button wire:click="simpanSemua" class="inline-flex items-center gap-2 bg-gradient-to-r from-indigo-500 to-blue-500 hover:from-indigo-400 hover:to-blue-400 text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-[0_0_20px_rgba(99,102,241,0.35)] hover:shadow-[0_0_28px_rgba(99,102,241,0.5)] active:scale-[0.98] transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Simpan Validasi
            </button>
            @endif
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

        <div class="bg-white/[0.03] ring-1 ring-white/[0.08] rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm min-w-[1000px]">
                    <thead>
                        <tr>
                            <th class="w-[18%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">NO / TANGGAL MASUK</th>
                            <th class="w-[28%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">USERNAME & EMAIL</th>
                            <th class="w-[20%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">REGION / DEVICE</th>
                            <th class="w-[34%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">PENGECEKAN HR</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($accounts as $account)
                            <tr wire:key="account-{{ $account->id }}" class="border-b border-white/[0.04] last:border-0 hover:bg-white/[0.03] transition-colors duration-150">
                                <td class="px-5 py-4 align-top">
                                    <div class="text-slate-400 font-medium">{{ $loop->iteration }}</div>
                                    <div class="text-slate-500 text-xs mt-1">
                                        {{ $account->yellowCartProcesses->first() ? $account->yellowCartProcesses->first()->processed_at->format('d M Y') : '-' }}
                                    </div>
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <div class="text-white font-medium">{{ $account->tiktok_username ?? '-' }}</div>
                                    <div class="text-slate-400 text-xs font-mono mt-1">{{ $account->google_email ?? '-' }}</div>
                                    @if(isset($account->is_re_raised) && $account->is_re_raised)
                                        <div class="mt-1 inline-flex items-center gap-1 bg-amber-500/10 text-amber-400 border border-amber-500/20 rounded-md px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wider w-max">
                                            Sedang Dinaikan Ulang
                                        </div>
                                    @endif
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <div class="text-sky-400 font-medium">{{ optional($account->region)->name ?? '-' }}</div>
                                    <div class="text-slate-400 text-xs mt-1">Device ID: <span class="text-slate-300 font-mono">{{ optional($account->device)->device_identifier ?? '-' }}</span></div>
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <div class="flex flex-col gap-2.5 w-full">
                                        <div class="relative w-full">
                                            <select wire:model.live="checksData.{{ $account->id }}.status" class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2 text-sm text-white focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full appearance-none cursor-pointer pr-10">
                                                <option value="PENDING" class="bg-[#13131f] text-slate-500">-- Pilih Status --</option>
                                                <option value="VALID" class="bg-[#13131f]">Valid (Keranjang Kuning Benar)</option>
                                                <option value="KERANJANG_LEPAS" class="bg-[#13131f]">Keranjang Lepas</option>
                                                <option value="BANNED" class="bg-[#13131f]">Banned</option>
                                                <option value="GANTI_DEVICE" class="bg-[#13131f]">Ganti Device</option>
                                            </select>
                                            <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                        </div>
                                        
                                        @if(isset($checksData[$account->id]['status']) && $checksData[$account->id]['status'] !== 'PENDING' && $checksData[$account->id]['status'] !== 'VALID')
                                            <input type="text" wire:model="checksData.{{ $account->id }}.notes" placeholder="Keterangan (Wajib)" class="bg-rose-500/[0.05] ring-1 ring-rose-500/30 rounded-xl px-3.5 py-2 text-sm text-rose-200 placeholder-rose-500/50 focus:outline-none focus:ring-2 focus:ring-rose-500/40 focus:bg-rose-500/[0.08] transition-all duration-200 w-full">
                                            @error('checksData.'.$account->id.'.notes') <span class="text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-4">
                                    <div class="py-16 text-center">
                                        <div class="w-12 h-12 mx-auto mb-4 rounded-2xl bg-white/[0.04] ring-1 ring-white/[0.08] flex items-center justify-center">
                                            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                                        </div>
                                        <p class="text-slate-500 text-sm font-medium">Tidak ada stok akun saat ini.</p>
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
