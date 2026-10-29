<nav x-data="{ open: false }" class="sticky top-0 z-50 bg-[#0a0a12]/70 backdrop-blur-xl border-b border-white/[0.06]">
    <div class="max-w-[1600px] mx-auto px-6 h-16 flex items-center gap-8">
        
        <!-- Logo -->
        <div class="shrink-0 flex items-center">
            <a href="{{ route('dashboard') }}" class="flex items-center">
                <img src="{{ asset('kurma-group-logo-asli-hd-putih.png') }}" alt="Kurma Group" class="h-10 w-auto drop-shadow-[0_0_15px_rgba(255,255,255,0.3)]">
            </a>
        </div>

        <!-- Navigation Links -->
        <div class="hidden sm:flex items-center gap-2">
            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-nav-link>

            @role('staff_akun|hr|operasional')
                <x-nav-link :href="route('staff.accounts.index')" :active="request()->routeIs('staff.accounts.*')">Daftar Akun</x-nav-link>
            @endrole

            @role('staff_akun')
                <x-nav-link :href="route('staff.operational.sent')" :active="request()->routeIs('staff.operational.sent')">Kirim ke Operasional</x-nav-link>
                <x-nav-link :href="route('staff.operational.returned')" :active="request()->routeIs('staff.operational.returned')">Akun Dikembalikan</x-nav-link>
                <x-nav-link :href="route('staff.yellow-cart.index')" :active="request()->routeIs('staff.yellow-cart.*')">Keranjang Kuning</x-nav-link>
            @endrole

            @role('operasional')
                <x-nav-link :href="route('operasional.incoming.index')" :active="request()->routeIs('operasional.incoming.*')">Akun Masuk</x-nav-link>
                <x-nav-link :href="route('operasional.processing.index')" :active="request()->routeIs('operasional.processing.*')">On Progress</x-nav-link>
                <x-nav-link :href="route('operasional.completed.index')" :active="request()->routeIs('operasional.completed.*')">Selesai</x-nav-link>
            @endrole

            @role('hr')
                <x-nav-link :href="route('hr.stock.index')" :active="request()->routeIs('hr.stock.*')">Stok Akun</x-nav-link>
                <x-nav-link :href="route('hr.verification.index')" :active="request()->routeIs('hr.verification.*')">Validasi</x-nav-link>
                <x-nav-link :href="route('hr.distribution.index')" :active="request()->routeIs('hr.distribution.*')">Distribusi</x-nav-link>
                <x-nav-link :href="route('hr.problematic.index')" :active="request()->routeIs('hr.problematic.*')">Akun Bermasalah</x-nav-link>
            @endrole

            @role('super_admin')
                <x-nav-link :href="route('super-admin.users.index')" :active="request()->routeIs('super-admin.users.*')">Manajemen Pengguna</x-nav-link>
                <x-nav-link :href="route('super-admin.regions.index')" :active="request()->routeIs('super-admin.regions.*')">Manajemen Region</x-nav-link>
            @endrole
        </div>

        <!-- Settings Dropdown -->
        <div class="hidden sm:flex sm:items-center ml-auto">
            <x-dropdown align="right" width="48">
                <x-slot name="trigger">
                    <button class="flex items-center gap-2 text-sm text-slate-300 bg-white/[0.05] hover:bg-white/[0.08] ring-1 ring-white/10 rounded-lg px-3 py-1.5 transition-colors focus:outline-none">
                        <div>{{ Auth::user()->name }}</div>
                        <svg class="fill-current h-4 w-4 text-slate-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </x-slot>

                <x-slot name="content">
                    <x-dropdown-link :href="route('profile.edit')">
                        {{ __('Profile') }}
                    </x-dropdown-link>

                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault();
                                            this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-dropdown-link>
                    </form>
                </x-slot>
            </x-dropdown>
        </div>

        <!-- Hamburger -->
        <div class="flex items-center sm:hidden ml-auto">
            <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-white hover:bg-white/[0.08] focus:outline-none transition duration-150 ease-in-out">
                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-[#0a0a12]/95 backdrop-blur-xl border-t border-white/[0.06]">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            
            @role('staff_akun|hr|operasional')
                <x-responsive-nav-link :href="route('staff.accounts.index')" :active="request()->routeIs('staff.accounts.*')">Daftar Akun</x-responsive-nav-link>
            @endrole
            @role('staff_akun')
                <x-responsive-nav-link :href="route('staff.operational.sent')" :active="request()->routeIs('staff.operational.sent')">Kirim ke Operasional</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('staff.operational.returned')" :active="request()->routeIs('staff.operational.returned')">Akun Dikembalikan</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('staff.yellow-cart.index')" :active="request()->routeIs('staff.yellow-cart.*')">Keranjang Kuning</x-responsive-nav-link>
            @endrole

            @role('super_admin')
                <x-responsive-nav-link :href="route('super-admin.users.index')" :active="request()->routeIs('super-admin.users.*')">Manajemen Pengguna</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('super-admin.regions.index')" :active="request()->routeIs('super-admin.regions.*')">Manajemen Region</x-responsive-nav-link>
            @endrole
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-white/[0.06]">
            <div class="px-4">
                <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-slate-400">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
