<div>
    <div class="max-w-[1600px] mx-auto px-6 py-8">
        
        <!-- Header Row -->
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold tracking-tight bg-gradient-to-r from-white to-slate-400 bg-clip-text text-transparent">
                {{ __('Distribusi ke Marketing') }}
            </h1>
            
            @if(count($accounts) > 0)
            <div class="flex items-center gap-3">
                @if($this->selectedCount > 0)
                    <span class="text-xs font-semibold text-indigo-300 bg-indigo-500/10 ring-1 ring-indigo-500/20 rounded-lg px-3 py-1.5">
                        {{ $this->selectedCount }} / {{ count($accounts) }} terpilih
                    </span>
                @endif
                <button wire:click="simpanSemua" class="inline-flex items-center gap-2 bg-gradient-to-r from-indigo-500 to-blue-500 hover:from-indigo-400 hover:to-blue-400 text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-[0_0_20px_rgba(99,102,241,0.35)] hover:shadow-[0_0_28px_rgba(99,102,241,0.5)] active:scale-[0.98] transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                    </svg>
                    Simpan Distribusi Terpilih
                </button>
            </div>
            @endif
        </div>

        <div class="w-full sm:w-96 relative mb-5">
            <svg class="w-4 h-4 text-slate-500 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari username atau nama pemegang..." class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl pl-10 pr-9 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 w-full transition-all">
            @if(!empty($search))
                <button wire:click="$set('search', '')" title="Hapus pencarian" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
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

        <!-- Card Form Tambah Marketing -->
        <div class="bg-white/[0.04] backdrop-blur-sm ring-1 ring-white/[0.08] rounded-2xl p-6 mb-6">
            <label for="newHolderName" class="text-white font-semibold text-sm mb-3 block">Tambah Nama Marketing Baru</label>
            <div class="flex gap-3 items-center">
                <input wire:model="newHolderName" id="newHolderName" type="text" placeholder="Masukkan nama marketing..." 
                    class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] flex-1 transition-all">
                <button wire:click="tambahHolder" class="inline-flex items-center justify-center gap-2 bg-white/[0.08] hover:bg-white/[0.12] text-white ring-1 ring-white/20 text-sm font-semibold px-6 py-2.5 rounded-xl transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah
                </button>
            </div>
            @error('newHolderName') <span class="text-rose-400 text-xs mt-2 block">{{ $message }}</span> @enderror
        </div>

        <!-- Container Tabel -->
        <div class="bg-white/[0.03] ring-1 ring-white/[0.08] rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm min-w-[1100px]">
                    <thead>
                        <tr>
                            <th class="w-[5%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">
                                @if(count($accounts) > 0)
                                    <input type="checkbox"
                                        wire:model.live="selectAll"
                                        wire:key="select-all-checkbox"
                                        x-data
                                        x-effect="$el.indeterminate = @js($this->isIndeterminate)"
                                        class="w-4 h-4 rounded border-white/20 bg-white/5 accent-indigo-500 focus:ring-indigo-500/50 cursor-pointer"
                                        title="Pilih Semua">
                                @else
                                    PILIH
                                @endif
                            </th>
                            <th class="w-[15%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">AKUN</th>
                            <th class="w-[25%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">PEMEGANG / TANGGAL AMBIL</th>
                            <th class="w-[20%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">USERNAME BARU (OPSIONAL)</th>
                            <th class="w-[35%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">KONDISI / CATATAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($accounts as $index => $account)
                            <tr wire:key="account-{{ $account->id }}" class="border-b border-white/[0.04] last:border-0 hover:bg-white/[0.03] transition-colors duration-150">
                                <td class="px-5 py-4 align-top">
                                    <div class="mt-1">
                                        <input wire:model.live="distributionsData.{{ $account->id }}.is_distribute" type="checkbox" 
                                            wire:key="checkbox-{{ $account->id }}"
                                            class="w-4 h-4 rounded border-white/20 bg-white/5 accent-indigo-500 focus:ring-indigo-500/50 cursor-pointer">
                                    </div>
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <div class="text-slate-400 text-xs mb-1 font-medium">{{ $loop->iteration }}</div>
                                    <div class="text-white font-medium text-sm">{{ $account->tiktok_username ?? '-' }}</div>
                                    @if(isset($account->is_re_raised) && $account->is_re_raised)
                                        <div class="mt-1 inline-flex items-center gap-1 bg-amber-500/10 text-amber-400 border border-amber-500/20 rounded-md px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wider w-max">
                                            Sedang Dinaikan Ulang
                                        </div>
                                    @endif
                                    <div class="inline-flex items-center gap-1 mt-2 bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 rounded-md px-2 py-0.5 text-[10px] uppercase font-bold tracking-wider">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        Terverifikasi
                                    </div>
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <div class="flex flex-col gap-2">
                                        <div class="relative">
                                            <select wire:model="distributionsData.{{ $account->id }}.holder_id" 
                                                class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2 text-sm text-white focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full appearance-none cursor-pointer pr-10">
                                                <option value="" class="bg-[#13131f] text-slate-500">-- Pilih Pemegang --</option>
                                                @foreach($holders as $holder)
                                                    <option value="{{ $holder->id }}" class="bg-[#13131f] text-white">{{ $holder->name }}</option>
                                                @endforeach
                                            </select>
                                            <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                        </div>
                                        <input wire:model="distributionsData.{{ $account->id }}.taken_at" type="date" 
                                            class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2 text-sm text-white focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full [color-scheme:dark]">
                                    </div>
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <input wire:model="distributionsData.{{ $account->id }}.username_new" type="text" placeholder="@baru" 
                                        class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full">
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <div class="flex flex-col gap-2">
                                        <div class="relative">
                                            <select wire:model="distributionsData.{{ $account->id }}.account_condition_id" 
                                                class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2 text-sm text-white focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full appearance-none cursor-pointer pr-10">
                                                <option value="" class="bg-[#13131f] text-slate-500">-- Pilih Kondisi --</option>
                                                @foreach($conditions as $cond)
                                                    <option value="{{ $cond->id }}" class="bg-[#13131f] text-white">{{ $cond->name }}</option>
                                                @endforeach
                                            </select>
                                            <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                        </div>
                                        <input wire:model="distributionsData.{{ $account->id }}.notes" type="text" placeholder="Catatan..." 
                                            class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full">
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-4">
                                    <div class="py-16 text-center">
                                        <div class="w-12 h-12 mx-auto mb-4 rounded-2xl bg-white/[0.04] ring-1 ring-white/[0.08] flex items-center justify-center">
                                            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                        </div>
                                        <p class="text-slate-500 text-sm font-medium">Tidak ada akun siap distribusi.</p>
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

