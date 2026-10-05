<div>
    <div class="bg-white shadow">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Distribusi ke Marketing') }}
                </h2>
                @if(count($accounts) > 0)
                <button wire:click="simpanSemua" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded transition">
                    Simpan Distribusi Terpilih
                </button>
                @endif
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
        @if (session()->has('error'))
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-md">
                {{ session('error') }}
            </div>
        @endif

        <div class="mb-6 bg-white p-4 shadow-sm sm:rounded-lg flex flex-col sm:flex-row items-center gap-4">
            <div class="flex-grow">
                <label for="newHolderName" class="block text-sm font-medium text-gray-700 mb-1">Tambah Nama Marketing Baru</label>
                <div class="flex gap-2">
                    <input wire:model="newHolderName" id="newHolderName" type="text" placeholder="Masukkan nama marketing..." class="w-full sm:w-1/2 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    <button wire:click="tambahHolder" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md font-bold text-sm transition">
                        + Tambah
                    </button>
                </div>
                @error('newHolderName') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pilih</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Akun</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pemegang / Tanggal Ambil</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username Baru (Opsional)</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kondisi / Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($accounts as $account)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <input wire:model="distributionsData.{{ $account->id }}.is_distribute" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 h-5 w-5">
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $loop->iteration }}</div>
                                    <div class="text-sm text-gray-500">{{ $account->tiktok_username ?? '-' }}</div>
                                    <div class="text-xs text-green-600 font-semibold mt-1">Terverifikasi</div>
                                </td>
                                <td class="px-6 py-4 min-w-[250px]">
                                    <div class="flex flex-col gap-2">
                                        <select wire:model="distributionsData.{{ $account->id }}.holder_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                            <option value="">Pilih Marketing</option>
                                            @foreach($holders as $holder)
                                                <option value="{{ $holder->id }}">{{ $holder->name }}</option>
                                            @endforeach
                                        </select>
                                        <input wire:model="distributionsData.{{ $account->id }}.taken_at" type="date" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    </div>
                                </td>
                                <td class="px-6 py-4 min-w-[200px]">
                                    <input wire:model="distributionsData.{{ $account->id }}.username_new" type="text" placeholder="@baru" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                </td>
                                <td class="px-6 py-4 min-w-[250px]">
                                    <div class="flex flex-col gap-2">
                                        <select wire:model="distributionsData.{{ $account->id }}.account_condition_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                            <option value="">Pilih Kondisi</option>
                                            @foreach($conditions as $cond)
                                                <option value="{{ $cond->id }}">{{ $cond->name }}</option>
                                            @endforeach
                                        </select>
                                        <input wire:model="distributionsData.{{ $account->id }}.notes" type="text" placeholder="Catatan..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                    Tidak ada akun tervalidasi yang siap didistribusikan.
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
