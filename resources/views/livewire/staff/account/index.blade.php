<div>
    <div class="bg-white shadow">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Daftar Akun') }}
                </h2>
                <div class="flex gap-4">
                    @role('hr')
                    <button wire:click="toggleManualForm" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded transition">
                        + Tambah Akun Lama
                    </button>
                    <button wire:click="toggleExcelForm" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded transition">
                        Upload Excel Lama
                    </button>
                    @endrole
                </div>
            </div>
        </div>
    </div>

    <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        @if (session()->has('message'))
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-md">
                {{ session('message') }}
            </div>
        @endif
        
        @if($showManualForm)
        <div class="bg-white shadow-sm sm:rounded-lg mb-6">
            <div class="p-6">
                <h3 class="font-bold text-lg mb-4">Input Akun Lama Manual (Legacy)</h3>
                <p class="text-sm text-gray-500 mb-4">Akun lama akan masuk ke Daftar Akun tapi tidak akan dikirim otomatis ke Operasional.</p>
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
                            <select wire:model="account_region_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Pilih Region</option>
                                @foreach($regions as $region)
                                    <option value="{{ $region->id }}">{{ $region->name }} ({{ $region->code }})</option>
                                @endforeach
                            </select>
                            @error('account_region_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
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
                                <option value="KERANJANG_LEPAS">KERANJANG LEPAS</option>
                            </select>
                            @error('account_status') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="mt-4 flex justify-end">
                        <button type="button" wire:click="toggleManualForm" class="mr-3 bg-gray-200 hover:bg-gray-300 font-bold py-2 px-4 rounded">Batal</button>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Simpan Akun Lama</button>
                    </div>
                </form>
            </div>
        </div>
        @endif

        @if($showExcelForm)
        <div class="bg-white shadow-sm sm:rounded-lg mb-6">
            <div class="p-6">
                <h3 class="font-bold text-lg mb-4">Upload Excel Akun Lama (Legacy)</h3>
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

        <!-- Filters -->
        <div class="bg-white shadow-sm sm:rounded-lg mb-6 p-6">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Pencarian</label>
                    <input wire:model.live.debounce.300ms="search" type="text" placeholder="Username/Email/No Akun" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Region</label>
                    <select wire:model.live="region_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        <option value="">Semua Region</option>
                        @foreach($regions as $region)
                            <option value="{{ $region->id }}">{{ $region->name }} ({{ $region->code }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Status</label>
                    <select wire:model.live="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        <option value="">Semua Status</option>
                        <option value="ACTIVE">ACTIVE</option>
                        <option value="LOGOUT">LOGOUT</option>
                        <option value="BANNED">BANNED</option>
                        <option value="INACTIVE">INACTIVE</option>
                        <option value="KERANJANG_LEPAS">KERANJANG LEPAS</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Tanggal Dari</label>
                    <input wire:model.live="date_from" type="date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Tanggal Sampai</label>
                    <input wire:model.live="date_to" type="date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No / Tanggal</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">TikTok & Email</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Region / Device</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Source & Status</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status Operasional</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keranjang Kuning</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Validasi HR</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Distribusi</th>
                            @role('hr')
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            @endrole
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($accounts as $account)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ ($accounts->currentPage() - 1) * $accounts->perPage() + $loop->iteration }}</div>
                                    <div class="text-sm text-gray-500">{{ $account->created_at->format('d M Y') }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $account->tiktok_username ?? '-' }}</div>
                                    <div class="text-sm text-gray-500">{{ $account->google_email ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ optional($account->region)->name ?? '-' }}</div>
                                    <div class="text-sm text-gray-500">Device ID: {{ optional($account->device)->phone_number ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        @if($account->account_source == 'NEW') bg-blue-100 text-blue-800 
                                        @else bg-gray-200 text-gray-800 @endif mb-1 block w-max">
                                        {{ $account->account_source }}
                                    </span>
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        @if($account->account_status == 'ACTIVE') bg-green-100 text-green-800 
                                        @elseif($account->account_status == 'BANNED') bg-red-100 text-red-800
                                        @elseif($account->account_status == 'LOGOUT') bg-yellow-100 text-yellow-800
                                        @else bg-gray-100 text-gray-800 @endif block w-max">
                                        {{ $account->account_status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $op = $account->operationalProcesses->last();
                                    @endphp
                                    @if($op)
                                        <div class="text-xs font-bold">{{ $op->status }}</div>
                                        @if($op->follower)
                                            <div class="text-xs text-gray-500">{{ $op->follower }} F | {{ $op->period }}</div>
                                        @endif
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $yc = $account->yellowCartProcesses->last();
                                    @endphp
                                    @if($yc)
                                        <div class="text-xs font-bold @if($yc->status == 'SUCCESS') text-green-600 @else text-red-600 @endif">{{ $yc->status }}</div>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $vr = $account->verifications->last();
                                    @endphp
                                    @if($vr)
                                        <div class="text-xs font-bold @if($vr->status == 'VALID') text-green-600 @else text-red-600 @endif">{{ $vr->status }}</div>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $dist = $account->distributions->last();
                                    @endphp
                                    @if($dist && $dist->status == 'DISTRIBUTED')
                                        <div class="text-xs font-bold text-indigo-600">{{ optional($dist->holder)->name ?? 'Marketing' }}</div>
                                        <div class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($dist->taken_at)->format('d M Y') }}</div>
                                        @if($dist->username_new)
                                            <div class="text-xs text-blue-500">{{ $dist->username_new }}</div>
                                        @endif
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                @role('hr')
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('staff.accounts.edit', $account->id) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                                </td>
                                @endrole
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-6 py-4 text-center text-gray-500">
                                    Tidak ada data akun yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $accounts->links() }}
            </div>
        </div>
    </div>
</div>