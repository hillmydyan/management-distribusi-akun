<div>
    <div class="max-w-[1600px] mx-auto px-6 py-8">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold tracking-tight bg-gradient-to-r from-white to-slate-400 bg-clip-text text-transparent">
                {{ __('Proses Keranjang Kuning') }}
            </h1>
            @if(count($accounts) > 0)
            <button wire:click="simpanSemua" class="inline-flex items-center gap-2 bg-gradient-to-r from-indigo-500 to-blue-500 hover:from-indigo-400 hover:to-blue-400 text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-[0_0_20px_rgba(99,102,241,0.35)] hover:shadow-[0_0_28px_rgba(99,102,241,0.5)] active:scale-[0.98] transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                Simpan Status Keranjang Kuning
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
                <table class="w-full text-sm min-w-[1200px]">
                    <thead>
                        <tr>
                            <th class="w-[4%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">NO</th>
                            <th class="w-[12%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">USERNAME</th>
                            <th class="w-[18%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">EMAIL</th>
                            <th class="w-[14%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">PASSWORD</th>
                            <th class="w-[10%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">REGION</th>
                            <th class="w-[22%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">STATUS KERANJANG KUNING</th>
                            <th class="w-[20%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">VALIDASI STAFF</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($accounts as $account)
                            <tr wire:key="yellow-cart-{{ $account->id }}" class="border-b border-white/[0.04] last:border-0 hover:bg-white/[0.03] transition-colors duration-150">
                                <td class="px-5 py-4 align-top">
                                    <div class="text-slate-400 text-sm font-medium">{{ $loop->iteration }}</div>
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <div class="text-white font-medium">{{ $account->tiktok_username ?? '-' }}</div>
                                    @if(isset($account->is_re_raised) && $account->is_re_raised)
                                        <div class="mt-1 inline-flex items-center gap-1 bg-amber-500/10 text-amber-400 border border-amber-500/20 rounded-md px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wider w-max">
                                            Sedang Dinaikan Ulang
                                        </div>
                                    @endif
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <div class="font-mono text-slate-400 text-xs truncate">{{ $account->google_email ?? '-' }}</div>
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <div class="flex items-center gap-2">
                                        <div class="font-mono text-slate-400 text-xs bg-white/[0.02] ring-1 ring-white/10 px-2 py-1 rounded truncate w-24" id="pw-{{$account->id}}" data-pw="{{ $account->google_password ? decrypt($account->google_password) : '-' }}">••••••••</div>
                                        <button onclick="togglePw('{{$account->id}}')" class="text-slate-400 hover:text-indigo-400 bg-white/[0.04] hover:bg-white/[0.08] ring-1 ring-white/10 p-1.5 rounded transition-all focus:outline-none">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        </button>
                                    </div>
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <span class="text-sky-400 font-medium text-sm">{{ optional($account->region)->name ?? '-' }}</span>
                                </td>
                                <td class="px-5 py-4 align-top">
                                    @php
                                        $lastOp = $account->operationalProcesses->last();
                                    @endphp
                                    @if($lastOp && $lastOp->notes == 'Auto Keranjang Kuning')
                                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium whitespace-nowrap bg-emerald-500/10 text-emerald-300 ring-1 ring-emerald-500/25">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Sudah (Auto Kerkun)
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium whitespace-nowrap bg-amber-500/10 text-amber-300 ring-1 ring-amber-500/25">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span> Belum
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <div class="flex flex-col gap-2.5">
                                        <div class="relative">
                                            <select wire:model.live="processesData.{{ $account->id }}.status" class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2 text-sm text-white focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full appearance-none cursor-pointer pr-10">
                                                <option value="NOT_PROCESSED" class="bg-[#13131f] text-slate-500">-- Pilih Validasi --</option>
                                                <option value="SUCCESS" class="bg-[#13131f]">Valid (Masuk Stok)</option>
                                                <option value="FAILED" class="bg-[#13131f]">Tidak Valid (Gagal)</option>
                                            </select>
                                            <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                        </div>
                                        
                                        @if(isset($processesData[$account->id]['status']) && $processesData[$account->id]['status'] === 'FAILED')
                                            <div class="relative">
                                                <select wire:model="processesData.{{ $account->id }}.failure_category_id" class="bg-rose-500/[0.05] ring-1 ring-rose-500/30 rounded-xl px-3.5 py-2 text-sm text-rose-200 focus:outline-none focus:ring-2 focus:ring-rose-500/40 focus:bg-rose-500/[0.08] transition-all duration-200 w-full appearance-none cursor-pointer pr-10">
                                                    <option value="" class="bg-[#13131f] text-rose-500/50">-- Pilih Kategori Gagal --</option>
                                                    @foreach($failureCategories as $cat)
                                                        <option value="{{ $cat->id }}" class="bg-[#13131f]">{{ str_replace(['Keranjang Kuning Gagal', 'Keranjang Kuning Lepas'], ['Gagal Kerkun', 'Kerkun Lepas'], $cat->name) }}</option>
                                                    @endforeach
                                                </select>
                                                <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-rose-500/70 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-4">
                                    <div class="py-16 text-center">
                                        <div class="w-12 h-12 mx-auto mb-4 rounded-2xl bg-white/[0.04] ring-1 ring-white/[0.08] flex items-center justify-center">
                                            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                        </div>
                                        <p class="text-slate-500 text-sm font-medium">Tidak ada akun yang kembali dari Operasional / Menunggu Keranjang Kuning.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script>
        const pwMap = {};
        function togglePw(id) {
            const el = document.getElementById('pw-' + id);
            if (!pwMap[id]) {
                el.textContent = el.dataset.pw;
                pwMap[id] = true;
            } else {
                el.textContent = '••••••••';
                pwMap[id] = false;
            }
        }
    </script>
</div>
