<div>
    <div class="max-w-[1600px] mx-auto px-6 py-8">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold tracking-tight bg-gradient-to-r from-white to-slate-400 bg-clip-text text-transparent">
                {{ __('Akun Masuk (Incoming)') }}
            </h1>
            @if(count($processes) > 0)
            <button wire:click="terimaSemua" class="inline-flex items-center gap-2 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-400 hover:to-teal-400 text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-[0_0_20px_rgba(16,185,129,0.3)] hover:shadow-[0_0_28px_rgba(16,185,129,0.4)] active:scale-[0.98] transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                Terima Semua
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
            <div class="overflow-x-auto">
                <table class="w-full text-sm min-w-[1000px]">
                    <thead>
                        <tr>
                            <th class="w-[5%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">NO</th>
                            <th class="w-[15%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">TANGGAL DIKIRIM</th>
                            <th class="w-[15%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">USERNAME</th>
                            <th class="w-[20%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">EMAIL</th>
                            <th class="w-[12%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">NO HP</th>
                            <th class="w-[10%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">REGION</th>
                            <th class="w-[23%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($processes as $process)
                            <tr wire:key="process-{{ $process->id }}" class="border-b border-white/[0.04] last:border-0 hover:bg-white/[0.03] transition-colors duration-150">
                                <td class="px-5 py-4 align-middle">
                                    <div class="text-slate-400 font-medium">{{ $loop->iteration }}</div>
                                </td>
                                <td class="px-5 py-4 align-middle">
                                    <div class="text-slate-300">{{ $process->sent_at ? $process->sent_at->format('d M Y H:i') : '-' }}</div>
                                </td>
                                <td class="px-5 py-4 align-middle">
                                    <div class="text-white font-medium">{{ $process->account->tiktok_username ?? '-' }}</div>
                                    @if(isset($account->is_re_raised) && $account->is_re_raised)
                                        <div class="mt-1 inline-flex items-center gap-1 bg-amber-500/10 text-amber-400 border border-amber-500/20 rounded-md px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wider w-max">
                                            Sedang Dinaikan Ulang
                                        </div>
                                    @endif
                                </td>
                                <td class="px-5 py-4 align-middle">
                                    <div class="font-mono text-slate-400 text-xs truncate">{{ $process->account->google_email ?? '-' }}</div>
                                </td>
                                <td class="px-5 py-4 align-middle">
                                    <div class="font-mono text-slate-400 text-xs">{{ optional($process->account->device)->phone_number ?? '-' }}</div>
                                </td>
                                <td class="px-5 py-4 align-middle">
                                    <span class="text-sky-400 font-medium">{{ optional($process->account->region)->name ?? '-' }}</span>
                                </td>
                                <td class="px-5 py-4 align-middle">
                                    <div class="flex flex-col gap-2">
                                        <button wire:click="terima({{ $process->id }})" class="w-full inline-flex items-center justify-center gap-1.5 bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-400 ring-1 ring-emerald-500/30 text-xs font-semibold px-3 py-2 rounded-lg transition-all">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            Terima
                                        </button>
                                        <div class="flex items-center gap-2">
                                            <input wire:model="notes.{{ $process->id }}" type="text" placeholder="Keterangan batal..." class="bg-white/[0.04] ring-1 ring-white/10 rounded-lg px-2.5 py-1.5 text-xs text-white focus:outline-none focus:ring-2 focus:ring-rose-500/40 w-full transition-all">
                                            <button wire:click="kembalikan({{ $process->id }})" class="flex-shrink-0 inline-flex items-center justify-center bg-rose-500/10 hover:bg-rose-500/20 text-rose-400 ring-1 ring-rose-500/30 text-xs font-semibold px-3 py-1.5 rounded-lg transition-all">
                                                Kembalikan
                                            </button>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-4">
                                    <div class="py-16 text-center">
                                        <div class="w-12 h-12 mx-auto mb-4 rounded-2xl bg-white/[0.04] ring-1 ring-white/[0.08] flex items-center justify-center">
                                            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                        </div>
                                        <p class="text-slate-500 text-sm font-medium">Tidak ada akun baru yang masuk.</p>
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
