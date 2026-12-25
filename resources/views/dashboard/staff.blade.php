<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between mb-2 mt-4">
            <h1 class="text-2xl font-semibold tracking-tight bg-gradient-to-r from-white to-slate-400 bg-clip-text text-transparent">
                {{ __('Dashboard Staff Akun') }}
            </h1>
        </div>
    </x-slot>

    <div class="space-y-8">
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-8 gap-4 mb-6">
            
            <!-- Total Keseluruhan Akun : Info -->
            <div class="group relative bg-white/[0.04] ring-1 ring-white/[0.08] rounded-2xl p-5 overflow-hidden transition-all duration-300 hover:-translate-y-0.5 hover:ring-indigo-400/30 hover:shadow-[0_8px_30px_rgba(0,0,0,0.3),0_0_24px_rgba(129,140,248,0.12)]">
                <div class="absolute -top-10 -right-10 w-28 h-28 rounded-full bg-indigo-500/10 blur-2xl group-hover:bg-indigo-500/20 transition-colors"></div>
                <div class="w-9 h-9 rounded-xl bg-indigo-500/15 ring-1 ring-indigo-500/20 flex items-center justify-center mb-4">
                    <svg class="w-[18px] h-[18px] text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <p class="text-xs font-medium text-slate-400 tracking-wide">Total Keseluruhan Akun</p>
                <p class="text-4xl font-bold mt-1 bg-gradient-to-r from-white to-blue-300 bg-clip-text text-transparent">{{ number_format($totalAkun) }}</p>
            </div>

            <!-- Total Akun Aktif : Sukses -->
            <div class="group relative bg-white/[0.04] ring-1 ring-white/[0.08] rounded-2xl p-5 overflow-hidden transition-all duration-300 hover:-translate-y-0.5 hover:ring-emerald-400/30 hover:shadow-[0_8px_30px_rgba(0,0,0,0.3),0_0_24px_rgba(52,211,153,0.12)]">
                <div class="absolute -top-10 -right-10 w-28 h-28 rounded-full bg-emerald-500/10 blur-2xl group-hover:bg-emerald-500/20 transition-colors"></div>
                <div class="w-9 h-9 rounded-xl bg-emerald-500/15 ring-1 ring-emerald-500/20 flex items-center justify-center mb-4">
                    <svg class="w-[18px] h-[18px] text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <p class="text-xs font-medium text-slate-400 tracking-wide">Total Akun Aktif</p>
                <p class="text-4xl font-bold mt-1 bg-gradient-to-r from-emerald-300 to-teal-400 bg-clip-text text-transparent">{{ number_format($totalAkunAktif) }}</p>
            </div>

            <!-- Akun Diproses : Proses -->
            <div class="group relative bg-white/[0.04] ring-1 ring-white/[0.08] rounded-2xl p-5 overflow-hidden transition-all duration-300 hover:-translate-y-0.5 hover:ring-amber-400/30 hover:shadow-[0_8px_30px_rgba(0,0,0,0.3),0_0_24px_rgba(251,191,36,0.12)]">
                <div class="absolute -top-10 -right-10 w-28 h-28 rounded-full bg-amber-500/10 blur-2xl group-hover:bg-amber-500/20 transition-colors"></div>
                <div class="w-9 h-9 rounded-xl bg-amber-500/15 ring-1 ring-amber-500/20 flex items-center justify-center mb-4">
                    <svg class="w-[18px] h-[18px] text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <p class="text-xs font-medium text-slate-400 tracking-wide">Akun Diproses</p>
                <p class="text-4xl font-bold mt-1 bg-gradient-to-r from-amber-300 to-yellow-400 bg-clip-text text-transparent">{{ number_format($akunDiproses) }}</p>
            </div>

            <!-- Gagal Kerkun : Gagal -->
            <div class="group relative bg-white/[0.04] ring-1 ring-white/[0.08] rounded-2xl p-5 overflow-hidden transition-all duration-300 hover:-translate-y-0.5 hover:ring-rose-400/30 hover:shadow-[0_8px_30px_rgba(0,0,0,0.3),0_0_24px_rgba(251,113,133,0.12)]">
                <div class="absolute -top-10 -right-10 w-28 h-28 rounded-full bg-rose-500/10 blur-2xl group-hover:bg-rose-500/20 transition-colors"></div>
                <div class="w-9 h-9 rounded-xl bg-rose-500/15 ring-1 ring-rose-500/20 flex items-center justify-center mb-4">
                    <svg class="w-[18px] h-[18px] text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
                <p class="text-xs font-medium text-slate-400 tracking-wide">Gagal Kerkun</p>
                <p class="text-4xl font-bold mt-1 bg-gradient-to-r from-rose-300 to-red-400 bg-clip-text text-transparent">{{ number_format($akunGagalKerkun) }}</p>
            </div>

            <!-- Kerkun Lepas : Lepas -->
            <div class="group relative bg-white/[0.04] ring-1 ring-white/[0.08] rounded-2xl p-5 overflow-hidden transition-all duration-300 hover:-translate-y-0.5 hover:ring-orange-400/30 hover:shadow-[0_8px_30px_rgba(0,0,0,0.3),0_0_24px_rgba(251,146,60,0.12)]">
                <div class="absolute -top-10 -right-10 w-28 h-28 rounded-full bg-orange-500/10 blur-2xl group-hover:bg-orange-500/20 transition-colors"></div>
                <div class="w-9 h-9 rounded-xl bg-orange-500/15 ring-1 ring-orange-500/20 flex items-center justify-center mb-4">
                    <svg class="w-[18px] h-[18px] text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941"></path></svg>
                </div>
                <p class="text-xs font-medium text-slate-400 tracking-wide">Kerkun Lepas</p>
                <p class="text-4xl font-bold mt-1 bg-gradient-to-r from-orange-300 to-amber-400 bg-clip-text text-transparent">{{ number_format($akunKerkunLepas) }}</p>
            </div>

            <!-- Kerkun Berhasil : Pemegang (Violet) -->
            <div class="group relative bg-white/[0.04] ring-1 ring-white/[0.08] rounded-2xl p-5 overflow-hidden transition-all duration-300 hover:-translate-y-0.5 hover:ring-violet-400/30 hover:shadow-[0_8px_30px_rgba(0,0,0,0.3),0_0_24px_rgba(167,139,250,0.12)]">
                <div class="absolute -top-10 -right-10 w-28 h-28 rounded-full bg-violet-500/10 blur-2xl group-hover:bg-violet-500/20 transition-colors"></div>
                <div class="w-9 h-9 rounded-xl bg-violet-500/15 ring-1 ring-violet-500/20 flex items-center justify-center mb-4">
                    <svg class="w-[18px] h-[18px] text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                </div>
                <p class="text-xs font-medium text-slate-400 tracking-wide">Kerkun Berhasil</p>
                <p class="text-4xl font-bold mt-1 bg-gradient-to-r from-violet-300 to-purple-400 bg-clip-text text-transparent">{{ number_format($kerkunBerhasil) }}</p>
            </div>

            <!-- Akun Ditolak : Keranjang Kuning Ditolak (klik untuk detail) -->
            <a href="{{ route('staff.yellow-cart.rejected') }}" class="group relative bg-white/[0.04] ring-1 ring-white/[0.08] rounded-2xl p-5 overflow-hidden transition-all duration-300 hover:-translate-y-0.5 hover:ring-pink-400/30 hover:shadow-[0_8px_30px_rgba(0,0,0,0.3),0_0_24px_rgba(244,114,182,0.12)] block cursor-pointer">
                <div class="absolute -top-10 -right-10 w-28 h-28 rounded-full bg-pink-500/10 blur-2xl group-hover:bg-pink-500/20 transition-colors"></div>
                <div class="w-9 h-9 rounded-xl bg-pink-500/15 ring-1 ring-pink-500/20 flex items-center justify-center mb-4">
                    <svg class="w-[18px] h-[18px] text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </div>
                <p class="text-xs font-medium text-slate-400 tracking-wide">Akun Ditolak</p>
                <p class="text-4xl font-bold mt-1 bg-gradient-to-r from-pink-300 to-fuchsia-400 bg-clip-text text-transparent">{{ number_format($akunDitolak) }}</p>
            </a>

            <!-- Akun Bermasalah : Merah Tua/Pink -->
            <div class="group relative bg-white/[0.04] ring-1 ring-white/[0.08] rounded-2xl p-5 overflow-hidden transition-all duration-300 hover:-translate-y-0.5 hover:ring-rose-400/30 hover:shadow-[0_8px_30px_rgba(0,0,0,0.3),0_0_24px_rgba(244,63,94,0.12)]">
                <div class="absolute -top-10 -right-10 w-28 h-28 rounded-full bg-rose-500/10 blur-2xl group-hover:bg-rose-500/20 transition-colors"></div>
                <div class="w-9 h-9 rounded-xl bg-rose-500/15 ring-1 ring-rose-500/20 flex items-center justify-center mb-4">
                    <svg class="w-[18px] h-[18px] text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                </div>
                <p class="text-xs font-medium text-slate-400 tracking-wide">Akun Bermasalah</p>
                <p class="text-4xl font-bold mt-1 text-white">{{ number_format($akunBermasalah) }}</p>
            </div>
        </div>

        <!-- Chart Section -->
        <div class="bg-white/[0.04] backdrop-blur-sm ring-1 ring-white/[0.08] rounded-2xl p-6">
            <h3 class="text-white font-semibold text-sm mb-4">Distribusi Akun per Region</h3>
            <div class="relative h-72">
                <canvas id="regionChart"></canvas>
            </div>
        </div>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                Chart.defaults.color = '#64748b';
                Chart.defaults.font.family = "'Inter', sans-serif";
                Chart.defaults.borderColor = 'rgba(255,255,255,0.04)';

                const ctx = document.getElementById('regionChart').getContext('2d');
                
                const grad = ctx.createLinearGradient(0, 0, 0, 300);
                grad.addColorStop(0, 'rgba(129,140,248,0.8)');
                grad.addColorStop(1, 'rgba(56,189,248,0.8)');
                
                const regionNames = [];
                const regionCounts = [];
                
                @foreach($regions as $index => $region)
                    regionNames.push('{{ $region->name }}');
                    regionCounts.push({{ $region->accounts_count }});
                @endforeach

                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: regionNames,
                        datasets: [{
                            label: 'Total Akun',
                            data: regionCounts,
                            backgroundColor: grad,
                            borderRadius: 8,
                            borderSkipped: false,
                            maxBarThickness: 48,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: 'rgba(255,255,255,0.04)' },
                                ticks: { color: '#64748b', stepSize: 1 }
                            },
                            x: {
                                grid: { color: 'rgba(255,255,255,0.04)' },
                                ticks: { color: '#64748b' }
                            }
                        },
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: { 
                                    color: '#94a3b8', 
                                    padding: 16, 
                                    usePointStyle: true,
                                    pointStyle: 'circle', 
                                    boxWidth: 6 
                                }
                            }
                        }
                    }
                });
            });
        </script>
    </div>
</x-app-layout>
