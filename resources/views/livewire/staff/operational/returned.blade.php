<div>
    <div class="max-w-[1600px] mx-auto px-6 py-8">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold tracking-tight bg-gradient-to-r from-white to-slate-400 bg-clip-text text-transparent">
                {{ __('Akun Dikembalikan dari Operasional') }}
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

        <div class="bg-white/[0.03] ring-1 ring-white/[0.08] rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm min-w-[1000px]">
                    <thead>
                        <tr>
                            <th class="w-[22%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">NO AKUN / PIC</th>
                            <th class="w-[25%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">USERNAME TIKTOK</th>
                            <th class="w-[35%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">KETERANGAN OPS</th>
                            <th class="w-[18%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($processes as $process)
                            <tr wire:key="process-{{ $process->id }}" class="border-b border-white/[0.04] last:border-0 hover:bg-white/[0.03] transition-colors duration-150">
                                <td class="px-5 py-4 align-top">
                                    <div class="text-white font-mono font-medium">{{ $process->account->account_number }}</div>
                                    <div class="text-slate-400 text-xs mt-1">PIC: <span class="text-indigo-400">{{ optional($process->pic)->name ?? '-' }}</span></div>
                                </td>
                                
                                <td class="px-5 py-4 align-top">
                                    @if($editingProcessId === $process->id)
                                        <div class="flex items-center gap-2">
                                            <input wire:model="editingUsername" type="text" class="bg-white/[0.04] ring-1 ring-white/10 rounded-lg px-2.5 py-1.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-indigo-500/40 w-full transition-all" @keydown.enter="$wire.updateUsername()">
                                            <button type="button" wire:click.prevent="updateUsername" class="inline-flex items-center justify-center bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-400 ring-1 ring-emerald-500/30 text-xs font-semibold px-2.5 py-1.5 rounded-lg transition-all">Simpan</button>
                                            <button type="button" wire:click.prevent="cancelEdit" class="inline-flex items-center justify-center bg-white/[0.06] hover:bg-white/[0.1] text-slate-300 ring-1 ring-white/10 text-xs font-medium px-2.5 py-1.5 rounded-lg transition-all">Batal</button>
                                        </div>
                                        @error('editingUsername') <span class="text-rose-400 text-xs mt-1.5 block">{{ $message }}</span> @enderror
                                    @else
                                        <div class="flex items-center gap-2">
                                            <span class="text-white font-medium">{{ $process->account->tiktok_username ?? '-' }}</span>
                                    @if(isset($account->is_re_raised) && $account->is_re_raised)
                                        <div class="mt-1 inline-flex items-center gap-1 bg-amber-500/10 text-amber-400 border border-amber-500/20 rounded-md px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wider w-max">
                                            Sedang Dinaikan Ulang
                                        </div>
                                    @endif
                                            <button wire:click="editUsername({{ $process->id }}, '{{ $process->account->tiktok_username }}')" class="text-indigo-400 hover:text-indigo-300 text-xs font-medium underline underline-offset-2 transition-colors">
                                                Edit
                                            </button>
                                        </div>
                                        <div class="text-slate-400 text-xs font-mono mt-1">{{ $process->account->google_email ?? '-' }}</div>
                                    @endif
                                </td>

                                <td class="px-5 py-4 align-top">
                                    <div class="inline-flex items-start gap-1.5 bg-rose-500/[0.07] ring-1 ring-rose-500/20 rounded-lg px-3 py-2">
                                        <svg class="w-4 h-4 text-rose-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                        <div>
                                            <span class="text-rose-400 font-semibold text-xs block mb-0.5">Alasan Dikembalikan:</span>
                                            <span class="text-rose-200/90 text-sm">{{ $process->notes ?? 'Tidak ada keterangan.' }}</span>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-5 py-4 align-top">
                                    <button wire:click="resend({{ $process->id }})" class="inline-flex items-center gap-2 bg-gradient-to-r from-indigo-500 to-blue-500 hover:from-indigo-400 hover:to-blue-400 text-white text-xs font-semibold px-4 py-2 rounded-xl shadow-[0_0_15px_rgba(99,102,241,0.3)] hover:shadow-[0_0_20px_rgba(99,102,241,0.4)] active:scale-[0.98] transition-all duration-200 whitespace-nowrap">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                        Kirim Ulang ke Ops
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-4">
                                    <div class="py-16 text-center">
                                        <div class="w-12 h-12 mx-auto mb-4 rounded-2xl bg-white/[0.04] ring-1 ring-white/[0.08] flex items-center justify-center">
                                            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 13l4 4L19 7"></path></svg>
                                        </div>
                                        <p class="text-slate-500 text-sm font-medium">Tidak ada akun yang dikembalikan.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($processes->hasPages())
            <div class="px-5 py-4 border-t border-white/[0.06]">
                {{ $processes->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
