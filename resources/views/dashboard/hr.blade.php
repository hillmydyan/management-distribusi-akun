<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard HR') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-500 text-sm">Stok Akun</div>
                    <div class="text-2xl font-bold">10</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-500 text-sm">Menunggu Validasi</div>
                    <div class="text-2xl font-bold">4</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-500 text-sm">Siap Distribusi</div>
                    <div class="text-2xl font-bold">6</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-500 text-sm">Telah Didistribusikan</div>
                    <div class="text-2xl font-bold">45</div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("Selamat datang, HR!") }}
                    <p class="mt-4 text-sm text-gray-600">Di sini Anda dapat memvalidasi akun yang masuk ke stok dan mendistribusikannya ke bagian Marketing.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
