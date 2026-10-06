<div class="max-w-[1600px] mx-auto px-6 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold tracking-tight bg-gradient-to-r from-white to-slate-400 bg-clip-text text-transparent">
            {{ __('Buat Akun Baru') }}
        </h1>
    </div>

    <div class="mb-6 flex gap-3">
        <button wire:click="setMode('manual')" class="inline-flex items-center gap-2 {{ $upload_mode === 'manual' ? 'bg-gradient-to-r from-indigo-500 to-blue-500 text-white shadow-[0_0_20px_rgba(99,102,241,0.35)]' : 'bg-white/[0.04] text-slate-300 ring-1 ring-white/10 hover:bg-white/[0.08]' }} text-sm font-semibold px-5 py-2.5 rounded-xl transition-all duration-200">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
            Input Manual
        </button>
        <button wire:click="setMode('excel')" class="inline-flex items-center gap-2 {{ $upload_mode === 'excel' ? 'bg-gradient-to-r from-emerald-500 to-teal-500 text-white shadow-[0_0_20px_rgba(16,185,129,0.3)]' : 'bg-white/[0.04] text-slate-300 ring-1 ring-white/10 hover:bg-white/[0.08]' }} text-sm font-semibold px-5 py-2.5 rounded-xl transition-all duration-200">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
            Upload via Excel
        </button>
    </div>

    @if($upload_mode === 'manual')
    <div class="bg-white/[0.04] backdrop-blur-sm ring-1 ring-white/[0.08] rounded-2xl p-6">
        <form wire:submit.prevent="save">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-xs font-medium text-slate-400 mb-1.5 block">Username TikTok</label>
                    <input wire:model="tiktok_username" type="text" class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full">
                    @error('tiktok_username') <span class="text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="text-xs font-medium text-slate-400 mb-1.5 block">Email Google <span class="text-rose-400">*</span></label>
                    <input wire:model="google_email" type="email" required class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full">
                    @error('google_email') <span class="text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="text-xs font-medium text-slate-400 mb-1.5 block">Password Google <span class="text-rose-400">*</span></label>
                    <input wire:model="google_password" type="text" required class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full">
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
                    Simpan Akun
                </button>
            </div>
        </form>
    </div>
    @else
    <div class="bg-white/[0.04] backdrop-blur-sm ring-1 ring-white/[0.08] rounded-2xl p-6">
        <div class="mb-6">
            <h3 class="text-white font-semibold text-base mb-1">Upload Data Excel</h3>
            <p class="text-sm text-slate-400">Pastikan file Anda memiliki kolom (Header baris pertama) berikut:</p>
            <div class="bg-[#13131f] ring-1 ring-white/10 p-3 rounded-lg mt-3 text-sm font-mono text-slate-300 overflow-x-auto">
                tiktok_username, google_email, google_password, region_id, phone_number, account_status
            </div>
            <p class="text-xs text-slate-500 mt-3">* Kolom <span class="text-indigo-400">google_email</span>, <span class="text-indigo-400">google_password</span>, dan <span class="text-indigo-400">region_id</span> (gunakan angka ID dari Region) bersifat wajib.</p>
        </div>

        <form wire:submit.prevent="uploadExcel">
            <div class="mb-6">
                <label class="text-xs font-medium text-slate-400 mb-2 block">File Excel (.xlsx, .xls, .csv) <span class="text-rose-400">*</span></label>
                <input wire:model="excel_file" type="file" required accept=".xlsx, .xls, .csv" class="block w-full text-sm text-slate-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-emerald-500/10 file:text-emerald-400 hover:file:bg-emerald-500/20 file:ring-1 file:ring-emerald-500/30 transition cursor-pointer">
                @error('excel_file') <span class="text-rose-400 text-xs block mt-2">{{ $message }}</span> @enderror
                
                <div wire:loading wire:target="excel_file" class="text-indigo-400 text-sm mt-3 flex items-center gap-2">
                    <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    Mengunggah file...
                </div>
            </div>
            
            <div class="mt-8 flex justify-end gap-3">
                <a href="{{ route('staff.accounts.index') }}" class="inline-flex items-center gap-2 bg-white/[0.06] hover:bg-white/[0.1] text-slate-200 ring-1 ring-white/10 text-sm font-medium px-4 py-2 rounded-xl active:scale-[0.98] transition-all duration-200">
                    Batal
                </a>
                <button type="submit" wire:loading.attr="disabled" class="inline-flex items-center gap-2 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-400 hover:to-teal-400 text-white shadow-[0_0_20px_rgba(16,185,129,0.3)] text-sm font-semibold px-5 py-2.5 rounded-xl active:scale-[0.98] transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Proses & Simpan
                </button>
            </div>
        </form>
    </div>
    @endif
</div>
