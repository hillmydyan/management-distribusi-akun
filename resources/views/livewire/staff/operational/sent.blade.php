<div>
    <div class="max-w-[1600px] mx-auto px-6 py-8">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold tracking-tight bg-gradient-to-r from-white to-slate-400 bg-clip-text text-transparent">
                {{ __('Kirim ke Tim Operasional') }}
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

        <!-- Toggle Buttons -->
        <div class="mb-6 flex gap-3">
            <button wire:click="toggleManualForm" class="inline-flex items-center gap-2 {{ $showManualForm ? 'bg-gradient-to-r from-indigo-500 to-blue-500 text-white shadow-[0_0_20px_rgba(99,102,241,0.35)]' : 'bg-white/[0.04] text-slate-300 ring-1 ring-white/10 hover:bg-white/[0.08]' }} text-sm font-semibold px-5 py-2.5 rounded-xl transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                Tambah Akun Manual
            </button>
            <button wire:click="toggleExcelForm" class="inline-flex items-center gap-2 {{ $showExcelForm ? 'bg-gradient-to-r from-emerald-500 to-teal-500 text-white shadow-[0_0_20px_rgba(16,185,129,0.3)]' : 'bg-white/[0.04] text-slate-300 ring-1 ring-white/10 hover:bg-white/[0.08]' }} text-sm font-semibold px-5 py-2.5 rounded-xl transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                Upload Excel
            </button>
        </div>

        <!-- Manual Form -->
        @if($showManualForm)
        <div class="bg-white/[0.04] backdrop-blur-sm ring-1 ring-white/[0.08] rounded-2xl p-6 mb-6">
            <h3 class="text-white font-semibold text-base mb-2">Input Akun Baru Manual</h3>
            <p class="text-sm text-slate-400 mb-6">Akun baru akan ditambahkan ke tabel di bawah untuk dikirim ke operasional.</p>
            <form wire:submit.prevent="saveManual">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Username TikTok</label>
                        <input wire:model="tiktok_username" type="text" class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full">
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
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Region <span class="text-rose-400">*</span></label>
                        <div class="relative">
                            <select wire:model="region_id" required class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full appearance-none cursor-pointer pr-10">
                                <option value="" class="bg-[#13131f] text-slate-500">Pilih Region</option>
                                @foreach($regions as $r)
                                    <option value="{{ $r->id }}" class="bg-[#13131f]">{{ $r->name }}</option>
                                @endforeach
                            </select>
                            <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                        @error('region_id') <span class="text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Nomor HP (Device)</label>
                        <input wire:model="phone_number" type="text" placeholder="Misal: 1" class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full">
                    </div>
                    <div>
                        <label class="text-xs font-medium text-slate-400 mb-1.5 block">Status Akun</label>
                        <div class="relative">
                            <select wire:model="account_status" required class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full appearance-none cursor-pointer pr-10">
                                <option value="ACTIVE" class="bg-[#13131f]">ACTIVE</option>
                                <option value="LOGOUT" class="bg-[#13131f]">LOGOUT</option>
                                <option value="BANNED" class="bg-[#13131f]">BANNED</option>
                                <option value="INACTIVE" class="bg-[#13131f]">INACTIVE</option>
                            </select>
                            <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                </div>
                <button type="submit" class="mt-6 inline-flex items-center gap-2 bg-gradient-to-r from-indigo-500 to-blue-500 hover:from-indigo-400 hover:to-blue-400 text-white text-sm font-semibold px-6 py-2.5 rounded-xl transition-all duration-200">
                    Simpan Akun
                </button>
            </form>
        </div>
        @endif

        <!-- Excel Form -->
        @if($showExcelForm)
        <div class="bg-white/[0.04] backdrop-blur-sm ring-1 ring-white/[0.08] rounded-2xl p-6 mb-6">
            <h3 class="text-white font-semibold text-base mb-2">Upload Excel</h3>
            <p class="text-sm text-slate-400 mb-4">Format: xlsx, xls, atau csv. Maksimal 10MB.</p>
            <form wire:submit.prevent="saveExcel">
                <input wire:model="excel_file" type="file" required accept=".xlsx, .xls, .csv" class="mb-4 block w-full text-sm text-slate-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-emerald-500/10 file:text-emerald-400 hover:file:bg-emerald-500/20 file:ring-1 file:ring-emerald-500/30 transition cursor-pointer">
                @error('excel_file') <span class="text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                <button type="submit" class="inline-flex items-center gap-2 bg-gradient-to-r from-emerald-500 to-teal-500 text-white text-sm font-semibold px-6 py-2.5 rounded-xl transition-all duration-200">
                    Import
                </button>
            </form>
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-[1fr_380px] gap-6">
            <!-- List Akun (Kiri) -->
            <div class="w-full">
                <div class="bg-white/[0.03] ring-1 ring-white/[0.08] rounded-2xl overflow-hidden">
                    <div class="flex justify-between items-center px-5 py-4 border-b border-white/[0.06] bg-white/[0.02]">
                        <h3 class="text-white font-semibold text-sm">Akun Tersedia</h3>
                        <div class="flex items-center gap-3">
                            @if(count($selectedAccounts) > 0)
                                <span class="text-xs font-semibold text-indigo-300 bg-indigo-500/10 ring-1 ring-indigo-500/20 rounded-lg px-3 py-1.5">
                                    {{ count($selectedAccounts) }} / {{ count($accounts) }} terpilih
                                </span>
                            @endif
                            <span class="text-slate-400 text-xs font-medium">Total: {{ count($accounts) }} akun</span>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr>
                                    <th class="w-16 px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">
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
                                    <th class="px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">TANGGAL</th>
                                    <th class="px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">USERNAME / EMAIL</th>
                                    <th class="px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">REGION / DEVICE</th>
                                    <th class="w-20 px-5 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-white/[0.06]">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($accounts as $account)
                                    <tr wire:key="account-{{ $account->id }}" class="border-b border-white/[0.04] last:border-0 hover:bg-white/[0.03] transition-colors duration-150">
                                        <td class="px-5 py-4 align-top">
                                            <div class="flex items-center h-full mt-1">
                                                <input wire:model.live="selectedAccounts" wire:key="checkbox-{{ $account->id }}" type="checkbox" value="{{ $account->id }}" class="w-4 h-4 rounded border-white/20 bg-white/5 accent-indigo-500 focus:ring-indigo-500/50 cursor-pointer">
                                            </div>
                                        </td>
                                        <td class="px-5 py-4 align-top">
                                            <div class="text-white text-sm font-medium">{{ $account->created_at->format('d M Y') }}</div>
                                        </td>
                                        <td class="px-5 py-4 align-top">
                                            <div class="text-white text-sm font-medium">{{ $account->tiktok_username ?? '-' }}</div>
                                            <div class="text-slate-400 text-xs font-mono mt-0.5">{{ $account->google_email }}</div>
                                        </td>
                                        <td class="px-5 py-4 align-top">
                                            <div class="text-sky-400 text-sm font-medium">{{ optional($account->region)->name ?? '-' }}</div>
                                            <div class="text-slate-400 text-xs mt-0.5">Device: {{ optional($account->device)->phone_number ?? '-' }}</div>
                                        </td>
                                        <td class="px-5 py-4 align-top">
                                            <button wire:click="editAccount({{ $account->id }})" type="button" title="Edit Akun" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white/[0.05] hover:bg-white/[0.1] ring-1 ring-white/10 text-slate-300 hover:text-white transition-all duration-150">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-5 py-4">
                                            <div class="py-16 text-center">
                                                <div class="w-12 h-12 mx-auto mb-4 rounded-2xl bg-white/[0.04] ring-1 ring-white/[0.08] flex items-center justify-center">
                                                    <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                                </div>
                                                <p class="text-slate-500 text-sm font-medium">Belum ada akun baru yang menunggu dikirim.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Form Pengiriman (Kanan) -->
            <div class="w-full">
                <div class="bg-white/[0.04] backdrop-blur-sm ring-1 ring-white/[0.08] rounded-2xl p-6 sticky top-6">
                    <h3 class="text-white font-semibold text-base mb-5">Detail Pengiriman</h3>
                    <form wire:submit.prevent="sendToOps">
                        <div class="mb-4">
                            <label class="text-xs font-medium text-slate-400 mb-1.5 block">Kategori <span class="text-rose-400">*</span></label>
                            <div class="relative">
                                <select wire:model="category_id" required class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full appearance-none cursor-pointer pr-10">
                                    <option value="" class="bg-[#13131f] text-slate-500">Pilih Kategori</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" class="bg-[#13131f]">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                                <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                            @error('category_id') <span class="text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="text-xs font-medium text-slate-400 mb-1.5 block">PIC Operasional <span class="text-rose-400">*</span></label>
                            <div class="relative">
                                <select wire:model="pic_user_id" required class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full appearance-none cursor-pointer pr-10">
                                    <option value="" class="bg-[#13131f] text-slate-500">Pilih PIC</option>
                                    @foreach($pics as $pic)
                                        <option value="{{ $pic->id }}" class="bg-[#13131f]">{{ $pic->name }}</option>
                                    @endforeach
                                </select>
                                <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                            @error('pic_user_id') <span class="text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-6">
                            <label class="text-xs font-medium text-slate-400 mb-1.5 block">Keterangan</label>
                            <textarea wire:model="notes" class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full h-28 resize-none" placeholder="Catatan tambahan..."></textarea>
                            @error('notes') <span class="text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        
                        @error('selectedAccounts') 
                            <div class="text-rose-400 text-xs font-medium mb-4 p-3 bg-rose-500/[0.07] ring-1 ring-rose-500/20 rounded-xl flex items-start gap-2">
                                <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                <span>{{ $message }}</span>
                            </div> 
                        @enderror

                        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-indigo-500 to-blue-500 hover:from-indigo-400 hover:to-blue-400 text-white text-sm font-semibold px-5 py-3 rounded-xl shadow-[0_0_20px_rgba(99,102,241,0.35)] hover:shadow-[0_0_28px_rgba(99,102,241,0.5)] active:scale-[0.98] transition-all duration-200 mt-2">
                            Kirim ke Operasional {{ count($selectedAccounts) > 0 ? '('.count($selectedAccounts).')' : '' }}
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Account Modal -->
    @if($editingAccountId !== null)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4" style="background: rgba(0,0,0,0.6);">
        <div wire:click.outside="cancelEdit" class="bg-[#13131f] ring-1 ring-white/10 rounded-2xl p-6 w-full max-w-lg shadow-2xl">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-white font-semibold text-base">Edit Akun</h3>
                <button wire:click="cancelEdit" type="button" class="text-slate-400 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <form wire:submit.prevent="updateAccount">
                <div class="mb-4">
                    <label class="text-xs font-medium text-slate-400 mb-1.5 block">Username TikTok</label>
                    <input wire:model="edit_tiktok_username" type="text" class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full">
                </div>
                <div class="mb-4">
                    <label class="text-xs font-medium text-slate-400 mb-1.5 block">Email Google <span class="text-rose-400">*</span></label>
                    <input wire:model="edit_google_email" type="email" required class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full">
                    @error('edit_google_email') <span class="text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div class="mb-4">
                    <label class="text-xs font-medium text-slate-400 mb-1.5 block">Region <span class="text-rose-400">*</span></label>
                    <div class="relative">
                        <select wire:model="edit_region_id" required class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full appearance-none cursor-pointer pr-10">
                            <option value="" class="bg-[#13131f] text-slate-500">Pilih Region</option>
                            @foreach($regions as $r)
                                <option value="{{ $r->id }}" class="bg-[#13131f]">{{ $r->name }}</option>
                            @endforeach
                        </select>
                        <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                    @error('edit_region_id') <span class="text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div class="mb-6">
                    <label class="text-xs font-medium text-slate-400 mb-1.5 block">Nomor HP (Device)</label>
                    <input wire:model="edit_phone_number" type="text" placeholder="Misal: 1" class="bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 focus:bg-white/[0.06] transition-all duration-200 w-full">
                </div>
                <div class="flex gap-3">
                    <button type="button" wire:click="cancelEdit" class="flex-1 inline-flex items-center justify-center bg-white/[0.06] hover:bg-white/[0.1] text-slate-300 ring-1 ring-white/10 text-sm font-semibold px-5 py-2.5 rounded-xl transition-all duration-200">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 inline-flex items-center justify-center bg-gradient-to-r from-indigo-500 to-blue-500 hover:from-indigo-400 hover:to-blue-400 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition-all duration-200">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>

