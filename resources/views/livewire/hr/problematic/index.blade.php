<div>
    <div class="max-w-[1600px] mx-auto px-6 py-8">
        
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold tracking-tight bg-gradient-to-r from-white to-slate-400 bg-clip-text text-transparent">
                {{ __('Akun Bermasalah (HR)') }}
            </h1>

            <!-- Filter Alasan (Email Bermasalah) -->
            <div class="relative">
                <select wire:model.live="reasonFilter" class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2 text-sm text-white focus:outline-none focus:ring-2 focus:ring-indigo-500/40 appearance-none cursor-pointer pr-9">
                    <option value="" class="bg-[#13131f]">Semua Alasan</option>
                    <option value="INACTIVE" class="bg-[#13131f]">Inactive</option>
                    <option value="BANNED" class="bg-[#13131f]">Banned</option>
                    <option value="OTHER" class="bg-[#13131f]">Lainnya</option>
                </select>
                <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </div>
        </div>

        <div class="bg-white/[0.03] ring-1 ring-white/[0.08] rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm min-w-[900px]">
                    <thead>
                        <tr>
                            <th class="w-[15%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">NO / TGL DICEK</th>
                            <th class="w-[25%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">USERNAME & EMAIL</th>
                            <th class="w-[25%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">MASALAH</th>
                            <th class="w-[35%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">KETERANGAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($accounts as $account)
                            @php
                                $problemSource = '-';
                                $problemDate = null;
                                $problemStatus = '-';
                                $problemNotes = '-';
                                $badgeColor = 'rose';

                                // Check from latest step backwards
                                if ($account->verifications->where('status', 'INVALID')->count() > 0) {
                                    $verif = $account->verifications->where('status', 'INVALID')->first();
                                    $problemSource = 'Validasi HR';
                                    $problemDate = $verif->verified_at;
                                    $problemStatus = 'INVALID';
                                    $problemNotes = $verif->notes;
                                } elseif ($account->stockChecks->whereIn('status', ['KERANJANG_LEPAS', 'BANNED'])->count() > 0) {
                                    $check = $account->stockChecks->whereIn('status', ['KERANJANG_LEPAS', 'BANNED'])->first();
                                    $problemSource = 'Cek Stok HR';
                                    $problemDate = $check->checked_at;
                                    $problemStatus = $check->status;
                                    $problemNotes = $check->notes;
                                } elseif ($account->yellowCartProcesses->where('status', 'FAILED')->count() > 0) {
                                    $cart = $account->yellowCartProcesses->where('status', 'FAILED')->first();
                                    $problemSource = 'Keranjang Kuning (Staff)';
                                    $problemDate = $cart->processed_at;
                                    $problemStatus = 'GAGAL (' . optional($cart->failureCategory)->name . ')';
                                    $problemNotes = $cart->notes;
                                } elseif ($account->account_status === 'INACTIVE') {
                                    $problemSource = 'Status Akun';
                                    $problemDate = $account->updated_at;
                                    $problemStatus = 'INACTIVE';
                                    $badgeColor = 'amber';
                                    $problemNotes = 'Akun ditandai Inactive.';
                                } elseif ($account->account_status === 'BANNED') {
                                    $problemSource = 'Status Akun';
                                    $problemDate = $account->updated_at;
                                    $problemStatus = 'BANNED';
                                    $problemNotes = 'Akun ditandai Banned.';
                                } elseif (!in_array($account->account_status, ['ACTIVE', 'LOGOUT'])) {
                                    $problemSource = 'Daftar Akun (Edit Manual)';
                                    $problemDate = $account->updated_at;
                                    $problemStatus = $account->account_status;
                                    $problemNotes = 'Status akun diubah secara manual menjadi ' . $account->account_status;
                                }
                            @endphp
                            <tr class="border-b border-white/[0.04] last:border-0 hover:bg-white/[0.03] transition-colors duration-150">
                                <td class="px-5 py-4 align-top">
                                    <div class="text-white font-medium mb-1">{{ $loop->iteration }}</div>
                                    <div class="text-slate-400 text-xs">
                                        {{ $problemDate ? \Carbon\Carbon::parse($problemDate)->format('d M Y') : '-' }}
                                    </div>
                                    <div class="text-[10px] text-slate-500 mt-1.5 uppercase font-semibold tracking-wide">{{ $problemSource }}</div>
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
                                    <span class="inline-flex items-center gap-1.5 bg-{{ $badgeColor }}-500/10 text-{{ $badgeColor }}-400 border border-{{ $badgeColor }}-500/20 rounded-md px-2 py-1 text-xs font-bold uppercase tracking-wider">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                        {{ str_replace('_', ' ', $problemStatus) }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <div class="text-slate-300 text-sm max-w-sm truncate" title="{{ $problemNotes ?? '-' }}">
                                        {{ $problemNotes ?? '-' }}
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-4">
                                    <div class="py-16 text-center">
                                        <div class="w-12 h-12 mx-auto mb-4 rounded-2xl bg-white/[0.04] ring-1 ring-white/[0.08] flex items-center justify-center">
                                            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 13l4 4L19 7"></path></svg>
                                        </div>
                                        <p class="text-slate-500 text-sm font-medium">Tidak ada akun bermasalah. Bagus!</p>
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

