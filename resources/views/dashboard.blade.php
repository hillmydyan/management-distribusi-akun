<x-app-layout>
    <div class="max-w-[1600px] mx-auto px-6 py-8">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold tracking-tight bg-gradient-to-r from-white to-slate-400 bg-clip-text text-transparent">
                {{ __('Dashboard') }}
            </h1>
        </div>

        <div class="bg-white/[0.03] ring-1 ring-white/[0.08] rounded-3xl p-8 relative overflow-hidden">
            <!-- Glow background -->
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-lg h-32 bg-indigo-500/10 rounded-full blur-[100px] pointer-events-none"></div>
            
            <div class="relative z-10 flex flex-col items-center justify-center text-center py-8">
                <div class="w-16 h-16 rounded-2xl bg-indigo-500/10 ring-1 ring-indigo-500/20 flex items-center justify-center text-indigo-400 mb-6">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
                
                <h3 class="text-2xl font-bold text-white mb-4 tracking-tight">Selamat Datang, Super Admin! <span class="inline-block animate-bounce ml-2">👑</span></h3>
                <p class="text-slate-400 mb-8 max-w-lg text-sm leading-relaxed">
                    Anda memiliki kendali penuh atas seluruh sistem. Silakan masuk ke menu Manajemen Pengguna untuk mengatur akses tim.
                </p>
                
                <div class="flex flex-wrap items-center justify-center gap-4">
                    <a href="{{ route('super-admin.users.index') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-indigo-500 to-blue-500 hover:from-indigo-400 hover:to-blue-400 text-white text-sm font-semibold px-6 py-3 rounded-xl shadow-[0_0_20px_rgba(99,102,241,0.35)] hover:shadow-[0_0_28px_rgba(99,102,241,0.5)] active:scale-[0.98] transition-all duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        Manajemen Pengguna
                    </a>
                    <a href="{{ route('super-admin.regions.index') }}" class="inline-flex items-center gap-2 bg-white/[0.06] hover:bg-white/[0.1] text-white ring-1 ring-white/10 text-sm font-semibold px-6 py-3 rounded-xl hover:shadow-[0_0_20px_rgba(255,255,255,0.1)] active:scale-[0.98] transition-all duration-200">
                        <svg class="w-5 h-5 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Manajemen Region
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
