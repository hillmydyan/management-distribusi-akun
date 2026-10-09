<div class="max-w-[1600px] mx-auto px-6 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold tracking-tight bg-gradient-to-r from-white to-slate-400 bg-clip-text text-transparent">
            {{ __('Edit Akun: ') }} <span class="text-indigo-400">{{ $account_number }}</span>
        </h1>
    </div>

    <div class="bg-white/[0.04] backdrop-blur-sm ring-1 ring-white/[0.08] rounded-2xl p-6">
        <form wire:submit.prevent="save">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <div>
                    <label class="text-xs font-medium text-slate-400 mb-1.5 block">Username TikTok (Lama)</label>
                    <input wire:model="tiktok_username" type="text" class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full">
                    @error('tiktok_username') <span class="text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="text-xs font-medium text-slate-400 mb-1.5 block">Username TikTok (Baru - Setelah Distribusi)</label>
                    <input wire:model="username_new" type="text" placeholder="Kosongkan jika belum didistribusikan" class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full">
                    @error('username_new') <span class="text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="text-xs font-medium text-slate-400 mb-1.5 block">Email Google <span class="text-rose-400">*</span></label>
                    <input wire:model="google_email" type="email" required class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full">
                    @error('google_email') <span class="text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="text-xs font-medium text-slate-400 mb-1.5 block">Password Google (Kosongkan jika tidak ingin diubah)</label>
                    <input wire:model="google_password" type="text" class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full">
                    @error('google_password') <span class="text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="text-xs font-medium text-slate-400 mb-1.5 block">Region / Negara <span class="text-rose-400">*</span></label>
                    <div class="relative">
                        <select wire:model="region_id" required class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full appearance-none cursor-pointer pr-10">
                            <option value="" class="bg-[#13131f] text-slate-500">Pilih Region</option>
                            @foreach($regions as $region)
                                <option value="{{ $region->id }}" class="bg-[#13131f]">{{ $region->name }} ({{ $region->code }})</option>
                            @endforeach
                        </select>
                        <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                    @error('region_id') <span class="text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="text-xs font-medium text-slate-400 mb-1.5 block">No HP</label>
                    <input wire:model="phone_number" type="text" placeholder="Contoh: 08123456789" class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full">
                    @error('phone_number') <span class="text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="text-xs font-medium text-slate-400 mb-1.5 block">Status Akun <span class="text-rose-400">*</span></label>
                    <div class="relative">
                        <select wire:model="account_status" required class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full appearance-none cursor-pointer pr-10">
                            <option value="ACTIVE" class="bg-[#13131f]">ACTIVE</option>
                            <option value="LOGOUT" class="bg-[#13131f]">LOGOUT</option>
                            <option value="BANNED" class="bg-[#13131f]">BANNED</option>
                            <option value="INACTIVE" class="bg-[#13131f]">INACTIVE</option>
                            <option value="KERANJANG_LEPAS" class="bg-[#13131f]">KERANJANG LEPAS</option>
                            <option value="EMAIL_BERMASALAH" class="bg-[#13131f]">EMAIL BERMASALAH</option>
                        </select>
                        <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                    @error('account_status') <span class="text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

            </div>
            
            <div class="mt-8 flex justify-end gap-3">
                <a href="{{ route('staff.accounts.index') }}" class="inline-flex items-center gap-2 bg-white/[0.06] hover:bg-white/[0.1] text-slate-200 ring-1 ring-white/10 text-sm font-medium px-4 py-2 rounded-xl active:scale-[0.98] transition-all duration-200">
                    Batal
                </a>
                <button type="submit" class="inline-flex items-center gap-2 bg-gradient-to-r from-indigo-500 to-blue-500 hover:from-indigo-400 hover:to-blue-400 text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-[0_0_20px_rgba(99,102,241,0.35)] hover:shadow-[0_0_28px_rgba(99,102,241,0.5)] active:scale-[0.98] transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
