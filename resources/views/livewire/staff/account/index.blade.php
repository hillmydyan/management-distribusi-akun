<div>
    <div class="max-w-[1600px] mx-auto px-6 py-8">
        
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold tracking-tight bg-gradient-to-r from-white to-slate-400 bg-clip-text text-transparent">
                {{ __('Daftar Akun') }}
            </h1>
            <div class="flex gap-3">
                @role('hr')
                <button wire:click="toggleManualForm" class="inline-flex items-center gap-2 bg-white/[0.06] hover:bg-white/[0.1] text-slate-200 ring-1 ring-white/10 text-sm font-medium px-4 py-2 rounded-xl active:scale-[0.98] transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Akun Lama
                </button>
                <button wire:click="toggleExcelForm" class="inline-flex items-center gap-2 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-400 hover:to-teal-400 text-white shadow-[0_0_20px_rgba(16,185,129,0.3)] text-sm font-semibold px-5 py-2.5 rounded-xl active:scale-[0.98] transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                    Upload Excel Lama
                </button>
                @endrole
            </div>
        </div>

        @if (session()->has('message'))
            <div class="flex items-start gap-3 bg-emerald-500/[0.07] ring-1 ring-emerald-500/20 rounded-2xl px-5 py-4 mb-5">
                <svg class="w-5 h-5 text-emerald-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <p class="text-emerald-200/90 text-sm leading-relaxed">{{ session('message') }}</p>
            </div>
        @endif
        
        <!-- Manual Form -->
        @if($showManualForm)
        <div class="bg-white/[0.04] backdrop-blur-sm ring-1 ring-white/[0.08] rounded-2xl p-6 mb-6">
            <h3 class="text-white font-semibold text-base mb-2">Input Akun Lama Manual (Legacy)</h3>
            <p class="text-sm text-slate-400 mb-6">Akun lama akan masuk ke Daftar Akun tapi tidak akan dikirim otomatis ke Operasional.</p>
            <form wire:submit.prevent="saveManual">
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
                            <select wire:model="account_region_id" required class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full appearance-none cursor-pointer pr-10">
                                <option value="" class="bg-[#13131f] text-slate-500">Pilih Region</option>
                                @foreach($regions as $region)
                                    <option value="{{ $region->id }}" class="bg-[#13131f]">{{ $region->name }} ({{ $region->code }})</option>
                                @endforeach
                            </select>
                            <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                        @error('account_region_id') <span class="text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">No HP (Device ID 1-500)</label>
                        <input wire:model="phone_number" type="text" placeholder="Misal: 1" class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full">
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
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" wire:click="toggleManualForm" class="inline-flex items-center gap-2 bg-white/[0.06] hover:bg-white/[0.1] text-slate-200 ring-1 ring-white/10 text-sm font-medium px-4 py-2 rounded-xl active:scale-[0.98] transition-all duration-200">Batal</button>
                    <button type="submit" class="inline-flex items-center gap-2 bg-gradient-to-r from-indigo-500 to-blue-500 hover:from-indigo-400 hover:to-blue-400 text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-[0_0_20px_rgba(99,102,241,0.35)] hover:shadow-[0_0_28px_rgba(99,102,241,0.5)] active:scale-[0.98] transition-all duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Simpan Akun Lama
                    </button>
                </div>
            </form>
        </div>
        @endif

        <!-- Excel Form -->
        @if($showExcelForm)
        <div class="bg-white/[0.04] backdrop-blur-sm ring-1 ring-white/[0.08] rounded-2xl p-6 mb-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-white font-semibold text-base">Upload Excel Akun Lama (Legacy)</h3>
                <button wire:click="downloadTemplate" type="button" class="inline-flex items-center gap-2 bg-white/[0.06] hover:bg-white/[0.1] text-slate-200 ring-1 ring-white/10 text-sm font-medium px-4 py-2 rounded-xl active:scale-[0.98] transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    Download Template CSV
                </button>
            </div>
            <p class="text-sm text-slate-400 mb-6">Pastikan file memiliki header: <code class="bg-[#13131f] ring-1 ring-white/10 px-1.5 py-0.5 rounded font-mono text-slate-300">tiktok_username, google_email, google_password, region_id, phone_number, account_status, is_distributed, marketing_name, is_advertised, username_new</code></p>
            <form wire:submit.prevent="saveExcel">
                <input wire:model="excel_file" type="file" required accept=".xlsx, .xls, .csv" class="mb-4 block w-full text-sm text-slate-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-emerald-500/10 file:text-emerald-400 hover:file:bg-emerald-500/20 file:ring-1 file:ring-emerald-500/30 transition cursor-pointer">
                @error('excel_file') <span class="text-rose-400 text-xs block mb-4">{{ $message }}</span> @enderror
                <div class="flex justify-end mt-4 gap-3">
                    <button type="button" wire:click="toggleExcelForm" class="inline-flex items-center gap-2 bg-white/[0.06] hover:bg-white/[0.1] text-slate-200 ring-1 ring-white/10 text-sm font-medium px-4 py-2 rounded-xl active:scale-[0.98] transition-all duration-200">Batal</button>
                    <button type="submit" wire:loading.attr="disabled" class="inline-flex items-center gap-2 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-400 hover:to-teal-400 text-white shadow-[0_0_20px_rgba(16,185,129,0.3)] text-sm font-semibold px-5 py-2.5 rounded-xl active:scale-[0.98] transition-all duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Proses & Simpan
                    </button>
                </div>
            </form>
        </div>
        @endif

        <!-- Filter Bar -->
        <div class="bg-white/[0.04] backdrop-blur-sm ring-1 ring-white/[0.08] rounded-2xl p-5 mb-4">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div>
                    <label class="text-xs font-medium text-slate-400 mb-1.5 block">Pencarian</label>
                    <input wire:model.live.debounce.300ms="search" type="text" placeholder="Username/Email/No Akun" class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full">
                </div>
                <div>
                    <label class="text-xs font-medium text-slate-400 mb-1.5 block">Region</label>
                    <div class="relative">
                        <select wire:model.live="region_id" class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full appearance-none cursor-pointer pr-10">
                            <option value="" class="bg-[#13131f] text-slate-500">Semua Region</option>
                            @foreach($regions as $region)
                                <option value="{{ $region->id }}" class="bg-[#13131f]">{{ $region->name }} ({{ $region->code }})</option>
                            @endforeach
                        </select>
                        <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
                <div>
                    <label class="text-xs font-medium text-slate-400 mb-1.5 block">Status</label>
                    <div class="relative">
                        <select wire:model.live="status" class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full appearance-none cursor-pointer pr-10">
                            <option value="" class="bg-[#13131f] text-slate-500">Semua Status</option>
                            <option value="ACTIVE" class="bg-[#13131f]">ACTIVE</option>
                            <option value="LOGOUT" class="bg-[#13131f]">LOGOUT</option>
                            <option value="BANNED" class="bg-[#13131f]">BANNED</option>
                            <option value="INACTIVE" class="bg-[#13131f]">INACTIVE</option>
                            <option value="KERANJANG_LEPAS" class="bg-[#13131f]">KERANJANG LEPAS</option>
                            <option value="EMAIL_BERMASALAH" class="bg-[#13131f]">EMAIL BERMASALAH</option>
                        </select>
                        <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
                <div>
                    <label class="text-xs font-medium text-slate-400 mb-1.5 block">Device ID (No HP)</label>
                    <input wire:model.live.debounce.300ms="device_id" type="text" placeholder="Misal: 1 atau 52" class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full">
                </div>
                <div></div>
            </div>
        </div>

        <!-- Table Container -->
        <div class="bg-white/[0.03] ring-1 ring-white/[0.08] rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full table-fixed text-sm min-w-[1200px]">
                    <thead>
                        <tr>
                            <th class="w-[7%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">NO / TANGGAL</th>
                            <th class="w-[18%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">USER / EMAIL / PW</th>
                            <th class="w-[10%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">REGION / DEVICE</th>
                            <th class="w-[13%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">SOURCE & STATUS</th>
                            <th class="w-[13%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">STATUS OPERASIONAL</th>
                            <th class="w-[11%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">KERANJANG KUNING</th>
                            <th class="w-[8%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">VALIDASI HR</th>
                            <th class="w-[12%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">DISTRIBUSI</th>
                            <th class="w-[8%] px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($accounts as $account)
                            <tr class="border-b border-white/[0.04] last:border-0 hover:bg-white/[0.03] transition-colors duration-150">
                                <td class="px-5 py-4 align-top">
                                    <div class="text-slate-400 text-xs">{{ ($accounts->currentPage() - 1) * $accounts->perPage() + $loop->iteration }}</div>
                                    <div class="text-slate-400 text-xs mt-0.5">{{ $account->created_at->format('d M Y') }}</div>
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <div class="text-white font-medium truncate">{{ $account->tiktok_username ? Str::start($account->tiktok_username, '@') : '-' }}</div>
                                    <div class="font-mono text-slate-400 text-xs truncate mt-0.5">{{ $account->google_email ?? '-' }}</div>
                                    <div class="font-mono text-slate-500 text-xs mt-1">Pw: {{ $account->google_password ? decrypt($account->google_password) : '-' }}</div>
                                    @if(isset($account->is_re_raised) && $account->is_re_raised)
                                        <div class="mt-1.5 inline-flex items-center gap-1 bg-amber-500/10 text-amber-400 border border-amber-500/20 rounded-md px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wider w-max">
                                            Sedang Dinaikan Ulang
                                        </div>
                                    @endif
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <div class="text-sky-400 font-medium">{{ optional($account->region)->name ?? '-' }}</div>
                                    <div class="text-slate-400 text-xs mt-0.5">Device ID: {{ optional($account->device)->phone_number ?? '-' }}</div>
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <div class="mb-1.5 flex flex-wrap gap-1.5">
                                        <!-- Source Badge -->
                                        @if($account->account_source == 'NEW')
                                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium whitespace-nowrap bg-sky-500/10 text-sky-300 ring-1 ring-sky-500/25">
                                                <span class="w-1.5 h-1.5 rounded-full bg-sky-400"></span> NEW
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium whitespace-nowrap bg-slate-500/10 text-slate-400 ring-1 ring-slate-500/25">
                                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> {{ $account->account_source }}
                                            </span>
                                        @endif
                                        
                                        <!-- Status Badge -->
                                        @php
                                            $st = $account->account_status;
                                            $stColor = match($st) {
                                                'ACTIVE' => 'emerald',
                                                'BANNED' => 'rose',
                                                'LOGOUT' => 'amber',
                                                'INACTIVE' => 'orange',
                                                'KERANJANG_LEPAS' => 'orange',
                                                'EMAIL_BERMASALAH' => 'rose',
                                                default => 'slate',
                                            };
                                        @endphp
                                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium whitespace-nowrap bg-{{$stColor}}-500/10 text-{{$stColor}}-300 ring-1 ring-{{$stColor}}-500/25">
                                            <span class="w-1.5 h-1.5 rounded-full bg-{{$stColor}}-400"></span> {{ $st }}
                                        </span>
                                    </div>
                                    @if($account->is_advertised)
                                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium whitespace-nowrap bg-emerald-500/10 text-emerald-300 ring-1 ring-emerald-500/25 mt-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Sudah Iklan
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 align-top">
                                    @php
                                        $op = $account->operationalProcesses->last();
                                    @endphp
                                    @if($op)
                                        <div class="text-slate-300">{{ $op->status }}</div>
                                        @if($op->follower)
                                            <div class="text-xs text-slate-400 mt-0.5">{{ $op->follower }} F | {{ $op->period }}</div>
                                        @endif
                                    @else
                                        <span class="text-slate-500">-</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 align-top">
                                    @php
                                        $yc = $account->yellowCartProcesses->last();
                                    @endphp
                                    @if($yc)
                                        @if($yc->status == 'SUCCESS' || str_contains(strtolower($yc->status), 'sudah'))
                                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium whitespace-nowrap bg-emerald-500/10 text-emerald-300 ring-1 ring-emerald-500/25">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> {{ $yc->status }}
                                            </span>
                                        @elseif($yc->status == 'Gagal')
                                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium whitespace-nowrap bg-rose-500/10 text-rose-300 ring-1 ring-rose-500/25">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span> {{ $yc->status }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium whitespace-nowrap bg-amber-500/10 text-amber-300 ring-1 ring-amber-500/25">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span> {{ $yc->status }}
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-slate-500">-</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 align-top">
                                    @php
                                        $vr = $account->verifications->last();
                                    @endphp
                                    @if($vr)
                                        @if($vr->status == 'VALID')
                                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium whitespace-nowrap bg-emerald-500/10 text-emerald-300 ring-1 ring-emerald-500/25">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Verified
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium whitespace-nowrap bg-rose-500/10 text-rose-300 ring-1 ring-rose-500/25">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span> {{ $vr->status }}
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-slate-500">-</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 align-top">
                                    @php
                                        $dist = $account->distributions->last();
                                    @endphp
                                    @if($dist && $dist->status == 'DISTRIBUTED')
                                        <div class="text-indigo-400 font-medium">{{ optional($dist->holder)->name ?? 'Marketing' }}</div>
                                        <div class="text-slate-400 text-xs mt-0.5">{{ \Carbon\Carbon::parse($dist->taken_at)->format('d M Y') }}</div>
                                        @if($dist->username_new)
                                            <div class="text-sky-400 text-xs mt-0.5">{{ $dist->username_new }}</div>
                                        @endif
                                    @else
                                        <span class="text-slate-500">-</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 align-top">
                                    @role('hr')
                                        <div class="flex flex-col gap-1.5">
                                            <a href="{{ route('staff.accounts.edit', $account->id) }}" class="inline-flex items-center justify-center gap-1.5 bg-white/[0.06] hover:bg-white/[0.1] text-slate-200 ring-1 ring-white/10 px-3.5 py-1.5 text-xs font-medium rounded-lg transition-all">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                                Edit
                                            </a>
                                            <button wire:click="toggleReRaised({{ $account->id }})" class="inline-flex items-center justify-center gap-1.5 px-3.5 py-1.5 text-xs font-medium rounded-lg transition-all {{ $account->is_re_raised ? 'bg-rose-500/10 text-rose-400 hover:bg-rose-500/20 ring-1 ring-rose-500/30' : 'bg-emerald-500/10 text-emerald-400 hover:bg-emerald-500/20 ring-1 ring-emerald-500/30' }}">
                                                @if($account->is_re_raised)
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                    Sudah Dinaikan
                                                @else
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                    Naikan Ulang
                                                @endif
                                            </button>
                                        </div>
                                    @endrole
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-5 py-4">
                                    <div class="py-20 text-center">
                                        <div class="w-12 h-12 mx-auto mb-4 rounded-2xl bg-white/[0.04] ring-1 ring-white/[0.08] flex items-center justify-center">
                                            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                        </div>
                                        <p class="text-slate-500 text-sm">Tidak ada akun ditemukan.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($accounts->hasPages())
            <div class="px-5 py-4 border-t border-white/[0.06]">
                {{ $accounts->links() }}
            </div>
            @endif
        </div>
    </div>
</div>