<x-app-layout>
    <div class="max-w-[1600px] mx-auto px-6 py-8">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight bg-gradient-to-r from-white to-slate-400 bg-clip-text text-transparent">
                    {{ __('Dashboard HR') }}
                </h1>
                <p class="text-sm text-slate-400 mt-1">Pantau ketersediaan, distribusi, dan status keseluruhan akun iklan.</p>
            </div>
        </div>

        <!-- Stats Grid (Row 1) -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-6">
            <!-- Total Akun -->
            <div class="group bg-white/[0.02] hover:bg-white/[0.04] ring-1 ring-white/[0.08] hover:ring-indigo-500/30 rounded-2xl p-6 transition-all duration-300 relative overflow-hidden min-h-[140px]">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-indigo-500/10 rounded-full blur-2xl group-hover:bg-indigo-500/20 transition-all"></div>
                <div class="flex justify-between items-start mb-2">
                    <div class="w-10 h-10 rounded-xl bg-indigo-500/10 ring-1 ring-indigo-500/20 flex items-center justify-center text-indigo-400">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                </div>
                <div>
                    <h3 class="text-3xl font-bold text-white mb-1">{{ number_format($totalAkun) }}</h3>
                    <p class="text-sm font-medium text-slate-400">Total Akun</p>
                </div>
            </div>

            <!-- Akun Tersedia -->
            <div class="group bg-white/[0.02] hover:bg-white/[0.04] ring-1 ring-white/[0.08] hover:ring-emerald-500/30 rounded-2xl p-6 transition-all duration-300 relative overflow-hidden min-h-[140px]">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-emerald-500/10 rounded-full blur-2xl group-hover:bg-emerald-500/20 transition-all"></div>
                <div class="flex justify-between items-start mb-2">
                    <div class="w-10 h-10 rounded-xl bg-emerald-500/10 ring-1 ring-emerald-500/20 flex items-center justify-center text-emerald-400">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
                <div>
                    <h3 class="text-3xl font-bold text-white mb-1">{{ number_format($akunTersedia) }}</h3>
                    <p class="text-sm font-medium text-slate-400">Total Akun Tersedia</p>
                    <p class="text-xs text-slate-500 mt-1">Aktif & Belum Ada Pemegang</p>
                </div>
            </div>

            <!-- Akun Dengan Pemegang -->
            <div class="group bg-white/[0.02] hover:bg-white/[0.04] ring-1 ring-white/[0.08] hover:ring-violet-500/30 rounded-2xl p-6 transition-all duration-300 relative overflow-hidden min-h-[140px]">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-violet-500/10 rounded-full blur-2xl group-hover:bg-violet-500/20 transition-all"></div>
                <div class="flex justify-between items-start mb-2">
                    <div class="w-10 h-10 rounded-xl bg-violet-500/10 ring-1 ring-violet-500/20 flex items-center justify-center text-violet-400">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                </div>
                <div>
                    <h3 class="text-3xl font-bold text-white mb-1">{{ number_format($akunPemegang) }}</h3>
                    <p class="text-sm font-medium text-slate-400">Dengan Pemegang</p>
                </div>
            </div>

            <!-- Akun Bermasalah -->
            <div class="group bg-white/[0.02] hover:bg-white/[0.04] ring-1 ring-white/[0.08] hover:ring-rose-500/30 rounded-2xl p-6 transition-all duration-300 relative overflow-hidden min-h-[140px]">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-rose-500/10 rounded-full blur-2xl group-hover:bg-rose-500/20 transition-all"></div>
                <div class="flex justify-between items-start mb-2">
                    <div class="w-10 h-10 rounded-xl bg-rose-500/10 ring-1 ring-rose-500/20 flex items-center justify-center text-rose-400">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                </div>
                <div>
                    <h3 class="text-3xl font-bold text-white mb-1">{{ number_format($akunRusak) }}</h3>
                    <p class="text-sm font-medium text-slate-400">Rusak / Bermasalah</p>
                </div>
            </div>
        </div>

        <!-- Stats Grid (Row 2) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <!-- Akun Kerkun Berhasil -->
            <div class="group bg-white/[0.02] hover:bg-white/[0.04] ring-1 ring-white/[0.08] hover:ring-emerald-500/30 rounded-2xl p-6 transition-all duration-300 relative overflow-hidden">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-emerald-500/10 rounded-full blur-2xl group-hover:bg-emerald-500/20 transition-all"></div>
                <div class="flex justify-between items-start mb-2">
                    <div class="w-10 h-10 rounded-xl bg-emerald-500/10 ring-1 ring-emerald-500/20 flex items-center justify-center text-emerald-400">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                    </div>
                </div>
                <div>
                    <h3 class="text-3xl font-bold text-white mb-1">{{ number_format($kerkunBerhasil) }}</h3>
                    <p class="text-sm font-medium text-slate-400">Kerkun Berhasil</p>
                </div>
            </div>
            
            <!-- Akun Kerkun Lepas -->
            <div class="group bg-white/[0.02] hover:bg-white/[0.04] ring-1 ring-white/[0.08] hover:ring-amber-500/30 rounded-2xl p-6 transition-all duration-300 relative overflow-hidden">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-amber-500/10 rounded-full blur-2xl group-hover:bg-amber-500/20 transition-all"></div>
                <div class="flex justify-between items-start mb-2">
                    <div class="w-10 h-10 rounded-xl bg-amber-500/10 ring-1 ring-amber-500/20 flex items-center justify-center text-amber-400">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path></svg>
                    </div>
                </div>
                <div>
                    <h3 class="text-3xl font-bold text-white mb-1">{{ number_format($kerkunLepas) }}</h3>
                    <p class="text-sm font-medium text-slate-400">Kerkun Lepas</p>
                </div>
            </div>
        </div>
        
        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8">
            <div class="bg-white/[0.02] ring-1 ring-white/[0.08] rounded-3xl p-6 relative overflow-hidden">
                <h3 class="text-white font-semibold text-sm mb-6 text-center">Distribusi Status Akun</h3>
                <div class="relative h-64">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
            <div class="bg-white/[0.02] ring-1 ring-white/[0.08] rounded-3xl p-6 relative overflow-hidden">
                <h3 class="text-white font-semibold text-sm mb-6 text-center">Status Iklan Akun</h3>
                <div class="relative h-64">
                    <canvas id="iklanChart"></canvas>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const chartOptions = { 
                    responsive: true, 
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right',
                            labels: { 
                                color: '#94a3b8',
                                padding: 20,
                                font: { family: "'Inter', sans-serif", size: 12 },
                                usePointStyle: true,
                                boxWidth: 8
                            }
                        }
                    },
                    layout: {
                        padding: 10
                    }
                };

                const statusCtx = document.getElementById('statusChart').getContext('2d');
                new Chart(statusCtx, {
                    type: 'doughnut',
                    data: {
                        labels: {!! json_encode(array_keys($statusCounts)) !!},
                        datasets: [{
                            data: {!! json_encode(array_values($statusCounts)) !!},
                            backgroundColor: ['#10b981', '#f59e0b', '#ef4444', '#64748b', '#3b82f6'],
                            borderColor: '#0f172a',
                            borderWidth: 2,
                            hoverOffset: 4
                        }]
                    },
                    options: chartOptions
                });

                const iklanCtx = document.getElementById('iklanChart').getContext('2d');
                new Chart(iklanCtx, {
                    type: 'doughnut',
                    data: {
                        labels: {!! json_encode(array_keys($iklanCounts)) !!},
                        datasets: [{
                            data: {!! json_encode(array_values($iklanCounts)) !!},
                            backgroundColor: ['#10b981', '#ef4444'],
                            borderColor: '#0f172a',
                            borderWidth: 2,
                            hoverOffset: 4
                        }]
                    },
                    options: chartOptions
                });
            });
        </script>
    </div>
</x-app-layout>
