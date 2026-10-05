<x-slot name="header">
    <div class="flex justify-between items-center">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Akun Bermasalah (HR)') }}
        </h2>
    </div>
</x-slot>

<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No / Tgl Dicek</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username & Email</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Masalah</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($accounts as $account)
                            @php
                                $problemSource = '-';
                                $problemDate = null;
                                $problemStatus = '-';
                                $problemNotes = '-';

                                // Check from latest step backwards
                                if ($account->verifications->where('status', 'INVALID')->count() > 0) {
                                    $verif = $account->verifications->where('status', 'INVALID')->first();
                                    $problemSource = 'Validasi HR';
                                    $problemDate = $verif->verified_at;
                                    $problemStatus = 'INVALID';
                                    $problemNotes = $verif->notes;
                                } elseif ($account->stockChecks->whereIn('status', ['KERANJANG_LEPAS', 'BANNED', 'GANTI_DEVICE'])->count() > 0) {
                                    $check = $account->stockChecks->whereIn('status', ['KERANJANG_LEPAS', 'BANNED', 'GANTI_DEVICE'])->first();
                                    $problemSource = 'Cek Stok HR';
                                    $problemDate = $check->checked_at;
                                    $problemStatus = $check->status;
                                    $problemNotes = $check->notes;
                                } elseif ($account->yellowCartProcesses->where('status', 'FAILED')->count() > 0) {
                                    $cart = $account->yellowCartProcesses->where('status', 'FAILED')->first();
                                    $problemSource = 'Keranjang Kuning (Staff)';
                                    $problemDate = $cart->processed_at;
                                    $problemStatus = 'GAGAL (' . optional($cart->failureCategory)->name . ')';
                                    $problemNotes = $cart->notes;
                                } elseif (!in_array($account->account_status, ['ACTIVE', 'LOGOUT'])) {
                                    $problemSource = 'Daftar Akun (Edit Manual)';
                                    $problemDate = $account->updated_at;
                                    $problemStatus = $account->account_status;
                                    $problemNotes = 'Status akun diubah secara manual menjadi ' . $account->account_status;
                                }
                            @endphp
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $loop->iteration }}</div>
                                    <div class="text-sm text-gray-500">
                                        {{ $problemDate ? \Carbon\Carbon::parse($problemDate)->format('d M Y') : '-' }}
                                    </div>
                                    <div class="text-xs text-gray-400 mt-1 font-semibold">{{ $problemSource }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $account->tiktok_username ?? '-' }}</div>
                                    <div class="text-sm text-gray-500">{{ $account->google_email ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                        {{ str_replace('_', ' ', $problemStatus) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate" title="{{ $problemNotes ?? '-' }}">
                                    {{ $problemNotes ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                    Tidak ada akun bermasalah.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
