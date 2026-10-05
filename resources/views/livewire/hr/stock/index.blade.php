<x-slot name="header">
    <div class="flex justify-between items-center">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Stok Akun (Cek & Validasi HR)') }}
        </h2>
    </div>
</x-slot>

<div>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <div class="flex justify-end mb-4">
            @if(count($accounts) > 0)
            <button wire:click="simpanSemua" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition">
                Simpan Validasi
            </button>
            @endif
        </div>

        @if (session()->has('message'))
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-md">
                {{ session('message') }}
            </div>
        @endif

        @if (session()->has('error'))
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-md">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No / Tanggal Masuk</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username & Email</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Region / Device</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pengecekan HR</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($accounts as $account)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $loop->iteration }}</div>
                                    <div class="text-sm text-gray-500">
                                        {{ $account->yellowCartProcesses->first() ? $account->yellowCartProcesses->first()->processed_at->format('d M Y') : '-' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $account->tiktok_username ?? '-' }}</div>
                                    <div class="text-sm text-gray-500">{{ $account->google_email ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ optional($account->region)->name ?? '-' }}</div>
                                    <div class="text-sm text-gray-500">{{ optional($account->device)->device_identifier ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex flex-col gap-2">
                                        <select wire:model.live="checksData.{{ $account->id }}.status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                            <option value="PENDING">Pilih Status</option>
                                            <option value="VALID">Valid (Keranjang Kuning Benar)</option>
                                            <option value="KERANJANG_LEPAS">Keranjang Lepas</option>
                                            <option value="BANNED">Banned</option>
                                            <option value="GANTI_DEVICE">Ganti Device</option>
                                        </select>
                                        
                                        @if(isset($checksData[$account->id]['status']) && $checksData[$account->id]['status'] !== 'PENDING' && $checksData[$account->id]['status'] !== 'VALID')
                                            <input type="text" wire:model="checksData.{{ $account->id }}.notes" placeholder="Keterangan (Wajib)" class="w-full rounded-md border-red-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm">
                                            @error('checksData.'.$account->id.'.notes') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                    Belum ada akun baru di dalam stok yang perlu dicek.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div>
