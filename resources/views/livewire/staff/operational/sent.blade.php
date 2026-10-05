<div>
    <div class="bg-white shadow">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Kirim ke Tim Operasional') }}
            </h2>
        </div>
    </div>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session()->has('message'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-md">
                    {{ session('message') }}
                </div>
            @endif

            <div class="mb-6 flex gap-4">
                <button wire:click="toggleManualForm" class="px-4 py-2 font-bold rounded {{ $showManualForm ? 'bg-blue-600 text-white' : 'bg-white border border-blue-600 text-blue-600' }}">
                    + Tambah Akun Manual
                </button>
                <button wire:click="toggleExcelForm" class="px-4 py-2 font-bold rounded {{ $showExcelForm ? 'bg-green-600 text-white' : 'bg-white border border-green-600 text-green-600' }}">
                    Upload Excel
                </button>
            </div>

            @if($showManualForm)
            <div class="bg-white shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="font-bold text-lg mb-4">Input Akun Baru Manual</h3>
                    <form wire:submit.prevent="saveManual">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Username TikTok</label>
                                <input wire:model="tiktok_username" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @error('tiktok_username') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Email Google *</label>
                                <input wire:model="google_email" type="email" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @error('google_email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Password Google *</label>
                                <input wire:model="google_password" type="text" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @error('google_password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Region / Negara *</label>
                                <select wire:model="region_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">Pilih Region</option>
                                    @foreach($regions as $region)
                                        <option value="{{ $region->id }}">{{ $region->name }} ({{ $region->code }})</option>
                                    @endforeach
                                </select>
                                @error('region_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">No HP (Device ID 1-500)</label>
                                <input wire:model="phone_number" type="text" placeholder="Misal: 1" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @error('phone_number') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Status Akun *</label>
                                <select wire:model="account_status" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="ACTIVE">ACTIVE</option>
                                    <option value="LOGOUT">LOGOUT</option>
                                    <option value="BANNED">BANNED</option>
                                    <option value="INACTIVE">INACTIVE</option>
                                </select>
                                @error('account_status') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="mt-4 flex justify-end">
                            <button type="button" wire:click="toggleManualForm" class="mr-3 bg-gray-200 hover:bg-gray-300 font-bold py-2 px-4 rounded">Batal</button>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Simpan Akun</button>
                        </div>
                    </form>
                </div>
            </div>
            @endif

            @if($showExcelForm)
            <div class="bg-white shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="font-bold text-lg mb-4">Upload Data Excel</h3>
                    <p class="text-sm text-gray-600 mb-2">Pastikan file memiliki header: <code>tiktok_username, google_email, google_password, region_id, phone_number, account_status</code></p>
                    <form wire:submit.prevent="saveExcel">
                        <input wire:model="excel_file" type="file" required accept=".xlsx, .xls, .csv" class="mb-4 block w-full text-sm">
                        @error('excel_file') <span class="text-red-500 text-xs block mb-4">{{ $message }}</span> @enderror
                        <div class="flex justify-end">
                            <button type="button" wire:click="toggleExcelForm" class="mr-3 bg-gray-200 hover:bg-gray-300 font-bold py-2 px-4 rounded">Batal</button>
                            <button type="submit" wire:loading.attr="disabled" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Proses & Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
            @endif

            <div class="flex flex-col md:flex-row gap-6">
                <!-- List Akun -->
                <div class="w-full md:w-2/3">
                    <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                        <div class="p-4 bg-gray-50 border-b flex justify-between items-center">
                            <h3 class="font-bold text-lg">Akun Baru Hari Ini (Belum Dikirim)</h3>
                            <span class="text-sm text-gray-500">Total: {{ count($accounts) }} akun</span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pilih</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Username / Email</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Region / Device</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse ($accounts as $account)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <input wire:model.live="selectedAccounts" type="checkbox" value="{{ $account->id }}" class="rounded border-gray-300 text-blue-600 shadow-sm">
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ $loop->iteration }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $account->tiktok_username ?? '-' }}<br>
                                                {{ $account->google_email }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ optional($account->region)->name ?? '-' }}<br>
                                                Device: {{ optional($account->device)->phone_number ?? '-' }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                                Belum ada akun baru yang menunggu dikirim.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Form Pengiriman -->
                <div class="w-full md:w-1/3">
                    <div class="bg-white shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="font-bold text-lg mb-4">Pengiriman ke Operasional</h3>
                            <form wire:submit.prevent="sendToOps">
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700">Kategori *</label>
                                    <select wire:model="category_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Pilih Kategori</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('category_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700">PIC Operasional *</label>
                                    <select wire:model="pic_user_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Pilih PIC</option>
                                        @foreach($pics as $pic)
                                            <option value="{{ $pic->id }}">{{ $pic->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('pic_user_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                <div class="mb-6">
                                    <label class="block text-sm font-medium text-gray-700">Keterangan</label>
                                    <textarea wire:model="notes" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                                    @error('notes') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                
                                @error('selectedAccounts') <div class="text-red-500 text-sm mb-4">{{ $message }}</div> @enderror

                                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition">
                                    Kirim {{ count($selectedAccounts) }} Akun
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>