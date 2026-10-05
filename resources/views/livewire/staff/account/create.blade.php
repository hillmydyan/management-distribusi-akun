<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Buat Akun Baru') }}
    </h2>
</x-slot>

<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <div class="mb-4">
            <button wire:click="setMode('manual')" class="px-4 py-2 mr-2 font-bold rounded {{ $upload_mode === 'manual' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700' }}">Input Manual</button>
            <button wire:click="setMode('excel')" class="px-4 py-2 font-bold rounded {{ $upload_mode === 'excel' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-700' }}">Upload via Excel</button>
        </div>

        @if($upload_mode === 'manual')
        <div class="bg-white shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <form wire:submit.prevent="save">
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
                            <label class="block text-sm font-medium text-gray-700">No HP</label>
                            <input wire:model="phone_number" type="text" placeholder="Contoh: 08123456789" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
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
                    
                    <div class="mt-8 flex justify-end">
                        <a href="{{ route('staff.accounts.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded mr-4 transition">
                            Batal
                        </a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition">
                            Simpan Akun
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @else
        <div class="bg-white shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="mb-6">
                    <h3 class="font-bold text-lg">Upload Data Excel</h3>
                    <p class="text-sm text-gray-600 mt-1">Pastikan file Anda memiliki kolom (Header baris pertama) berikut:</p>
                    <div class="bg-gray-100 p-3 rounded mt-2 text-sm font-mono overflow-x-auto">
                        tiktok_username, google_email, google_password, region_id, phone_number, account_status
                    </div>
                    <p class="text-xs text-gray-500 mt-2">* Kolom <span class="font-bold">google_email</span>, <span class="font-bold">google_password</span>, dan <span class="font-bold">region_id</span> (gunakan angka ID dari Region) bersifat wajib.</p>
                </div>

                <form wire:submit.prevent="uploadExcel">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">File Excel (.xlsx, .xls, .csv) *</label>
                        <input wire:model="excel_file" type="file" required accept=".xlsx, .xls, .csv" class="mt-2 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100">
                        @error('excel_file') <span class="text-red-500 text-xs block mt-1">{{ $message }}</span> @enderror
                        
                        <div wire:loading wire:target="excel_file" class="text-blue-500 text-sm mt-2">
                            Mengunggah file...
                        </div>
                    </div>
                    
                    <div class="mt-8 flex justify-end">
                        <a href="{{ route('staff.accounts.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded mr-4 transition">
                            Batal
                        </a>
                        <button type="submit" wire:loading.attr="disabled" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded transition">
                            Proses & Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif
    </div>
</div>
