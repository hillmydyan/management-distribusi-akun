<div>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Akun Dikembalikan dari Operasional') }}
            </h2>
        </div>
    </x-slot>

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

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <div class="p-6 text-gray-900 border-b border-gray-200 bg-gray-50">
                    <p class="text-sm">Berikut adalah akun yang dikembalikan oleh tim Operasional (misal karena typo username atau tidak ditemukan). Anda bisa mengubah username di sini lalu mengirimnya ulang.</p>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No Akun / PIC</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username TikTok</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keterangan Ops</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($processes as $process)
                                <tr wire:key="process-{{ $process->id }}">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $process->account->account_number }}</div>
                                        <div class="text-xs text-gray-500 mt-1">PIC: {{ optional($process->pic)->name ?? '-' }}</div>
                                    </td>
                                    
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @if($editingProcessId === $process->id)
                                            <div class="flex items-center space-x-2">
                                                <input wire:model="editingUsername" type="text" class="rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" @keydown.enter="$wire.updateUsername()">
                                                <button type="button" wire:click.prevent="updateUsername" class="text-green-600 hover:text-green-800 font-bold bg-green-100 px-2 py-1 rounded">Simpan</button>
                                                <button type="button" wire:click.prevent="cancelEdit" class="text-gray-500 hover:text-gray-700 bg-gray-100 px-2 py-1 rounded">Batal</button>
                                            </div>
                                            @error('editingUsername') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                        @else
                                            <div class="flex items-center space-x-2">
                                                <span class="text-gray-900">{{ $process->account->tiktok_username ?? '-' }}</span>
                                                <button wire:click="editUsername({{ $process->id }}, '{{ $process->account->tiktok_username }}')" class="text-blue-500 hover:text-blue-700 underline text-xs">
                                                    Edit
                                                </button>
                                            </div>
                                            <div class="text-xs text-gray-500 mt-1">{{ $process->account->google_email ?? '-' }}</div>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        <span class="font-bold text-red-600">Alasan: </span>
                                        {{ $process->notes ?? 'Tidak ada keterangan.' }}
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button wire:click="resend({{ $process->id }})" class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1 rounded-md text-xs">
                                            Kirim Ulang ke Ops
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                        Tidak ada akun yang dikembalikan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $processes->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
