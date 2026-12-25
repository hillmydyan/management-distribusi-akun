<x-app-layout>
    <div class="max-w-[1600px] mx-auto px-6 py-8">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight bg-gradient-to-r from-white to-slate-400 bg-clip-text text-transparent">
                    {{ __('Dashboard Operasional') }}
                </h1>
                <p class="text-sm text-slate-400 mt-1">Pantau performa dan manajemen akun iklan TikTok harian Anda.</p>
            </div>
            
            <!-- Quick Actions / Filters could go here -->
            <div class="flex items-center gap-3">
                <div class="inline-flex items-center gap-2 bg-white/[0.04] ring-1 ring-white/10 rounded-xl px-4 py-2">
                    <div class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></div>
                    <span class="text-sm font-medium text-slate-300">Sistem Aktif</span>
                </div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 mb-8">
            <!-- Akun Masuk -->
            <div class="group relative bg-white/[0.04] ring-1 ring-white/[0.08] rounded-2xl p-5 overflow-hidden transition-all duration-300 hover:-translate-y-0.5 hover:ring-indigo-400/30 hover:shadow-[0_8px_30px_rgba(0,0,0,0.3),0_0_24px_rgba(129,140,248,0.12)]">
                <div class="absolute -top-10 -right-10 w-28 h-28 rounded-full bg-indigo-500/10 blur-2xl group-hover:bg-indigo-500/20 transition-colors"></div>
                <div class="w-9 h-9 rounded-xl bg-indigo-500/15 ring-1 ring-indigo-500/20 flex items-center justify-center mb-4">
                    <svg class="w-[18px] h-[18px] text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                </div>
                <p class="text-xs font-medium text-slate-400 tracking-wide">Akun Masuk</p>
                <p class="text-4xl font-bold mt-1 bg-gradient-to-r from-white to-indigo-300 bg-clip-text text-transparent">{{ $akunMasuk }}</p>
                <p class="text-xs text-indigo-300/80 mt-2">Menunggu diproses</p>
            </div>

            <!-- On Progress -->
            <div class="group relative bg-white/[0.04] ring-1 ring-white/[0.08] rounded-2xl p-5 overflow-hidden transition-all duration-300 hover:-translate-y-0.5 hover:ring-amber-400/30 hover:shadow-[0_8px_30px_rgba(0,0,0,0.3),0_0_24px_rgba(251,191,36,0.12)]">
                <div class="absolute -top-10 -right-10 w-28 h-28 rounded-full bg-amber-500/10 blur-2xl group-hover:bg-amber-500/20 transition-colors"></div>
                <div class="w-9 h-9 rounded-xl bg-amber-500/15 ring-1 ring-amber-500/20 flex items-center justify-center mb-4">
                    <svg class="w-[18px] h-[18px] text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <p class="text-xs font-medium text-slate-400 tracking-wide">On Progress</p>
                <p class="text-4xl font-bold mt-1 bg-gradient-to-r from-amber-300 to-yellow-400 bg-clip-text text-transparent">{{ $onProgress }}</p>
                <p class="text-xs text-amber-300/80 mt-2">Sedang dikerjakan</p>
            </div>

            <!-- Selesai -->
            <div class="group relative bg-white/[0.04] ring-1 ring-white/[0.08] rounded-2xl p-5 overflow-hidden transition-all duration-300 hover:-translate-y-0.5 hover:ring-sky-400/30 hover:shadow-[0_8px_30px_rgba(0,0,0,0.3),0_0_24px_rgba(56,189,248,0.12)]">
                <div class="absolute -top-10 -right-10 w-28 h-28 rounded-full bg-sky-500/10 blur-2xl group-hover:bg-sky-500/20 transition-colors"></div>
                <div class="w-9 h-9 rounded-xl bg-sky-500/15 ring-1 ring-sky-500/20 flex items-center justify-center mb-4">
                    <svg class="w-[18px] h-[18px] text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <p class="text-xs font-medium text-slate-400 tracking-wide">Selesai</p>
                <p class="text-4xl font-bold mt-1 bg-gradient-to-r from-sky-300 to-blue-400 bg-clip-text text-transparent">{{ $selesai }}</p>
                <p class="text-xs text-sky-300/80 mt-2">Siap distribusikan</p>
            </div>

            <!-- Total Akun -->
            <div class="group relative bg-white/[0.04] ring-1 ring-white/[0.08] rounded-2xl p-5 overflow-hidden transition-all duration-300 hover:-translate-y-0.5 hover:ring-emerald-400/30 hover:shadow-[0_8px_30px_rgba(0,0,0,0.3),0_0_24px_rgba(52,211,153,0.12)]">
                <div class="absolute -top-10 -right-10 w-28 h-28 rounded-full bg-emerald-500/10 blur-2xl group-hover:bg-emerald-500/20 transition-colors"></div>
                <div class="w-9 h-9 rounded-xl bg-emerald-500/15 ring-1 ring-emerald-500/20 flex items-center justify-center mb-4">
                    <svg class="w-[18px] h-[18px] text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                </div>
                <p class="text-xs font-medium text-slate-400 tracking-wide">Total Akun Iklan</p>
                <p class="text-4xl font-bold mt-1 bg-gradient-to-r from-emerald-300 to-teal-400 bg-clip-text text-transparent">{{ $totalAkunIklan }}</p>
                <p class="text-xs text-emerald-300/80 mt-2">Total keseluruhan</p>
            </div>

            <!-- Akun Logout -->
            <div class="group relative bg-white/[0.04] ring-1 ring-white/[0.08] rounded-2xl p-5 overflow-hidden transition-all duration-300 hover:-translate-y-0.5 hover:ring-rose-400/30 hover:shadow-[0_8px_30px_rgba(0,0,0,0.3),0_0_24px_rgba(244,63,94,0.12)] col-span-2 md:col-span-2 lg:col-span-1">
                <div class="absolute -top-10 -right-10 w-28 h-28 rounded-full bg-rose-500/10 blur-2xl group-hover:bg-rose-500/20 transition-colors"></div>
                <div class="w-9 h-9 rounded-xl bg-rose-500/15 ring-1 ring-rose-500/20 flex items-center justify-center mb-4">
                    <svg class="w-[18px] h-[18px] text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                </div>
                <p class="text-xs font-medium text-slate-400 tracking-wide">Akun Logout</p>
                <p class="text-4xl font-bold mt-1 bg-gradient-to-r from-rose-300 to-red-400 bg-clip-text text-transparent">{{ $akunLogout }}</p>
                <p class="text-xs text-rose-300/80 mt-2">Perlu login ulang</p>
            </div>
        </div>
        
        <!-- Charts Section -->
        <div class="bg-white/[0.02] ring-1 ring-white/[0.08] rounded-3xl p-6 lg:p-8 mb-8 relative overflow-hidden">
            <!-- Glow background untuk chart -->
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-lg h-32 bg-indigo-500/10 rounded-full blur-[100px] pointer-events-none"></div>
            
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 relative z-10">
                <div>
                    <h3 class="text-lg font-semibold text-white">Tren Akun Selesai</h3>
                    <p class="text-sm text-slate-400 mt-1">Pergerakan akun yang diselesaikan setiap hari dalam 7 hari terakhir</p>
                </div>
            </div>
            
            <div class="relative h-80 w-full z-10">
                <canvas id="weeklyCompletedChart"></canvas>
            </div>
        </div>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const ctx = document.getElementById('weeklyCompletedChart').getContext('2d');
                
                // Create gradient for the line chart fill
                let gradient = ctx.createLinearGradient(0, 0, 0, 400);
                gradient.addColorStop(0, 'rgba(99, 102, 241, 0.5)'); // Indigo 500
                gradient.addColorStop(1, 'rgba(99, 102, 241, 0)');

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: {!! json_encode($weeklyCompletedLabels) !!},
                        datasets: [{
                            label: 'Akun Selesai',
                            data: {!! json_encode($weeklyCompletedData) !!},
                            borderColor: '#818cf8', // Indigo 400
                            backgroundColor: gradient,
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointBorderColor: '#c7d2fe', // Indigo 200
                            pointBackgroundColor: '#4f46e5', // Indigo 600
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            pointHoverRadius: 6
                        }]
                    },
                    options: { 
                        responsive: true, 
                        maintainAspectRatio: false,
                        interaction: {
                            mode: 'index',
                            intersect: false,
                        },
                        scales: {
                            x: {
                                grid: { 
                                    color: 'rgba(255,255,255,0.03)',
                                    drawBorder: false
                                },
                                ticks: { 
                                    color: '#94a3b8',
                                    font: { family: "'Inter', sans-serif", size: 12 }
                                }
                            },
                            y: { 
                                beginAtZero: true, 
                                grid: { 
                                    color: 'rgba(255,255,255,0.03)',
                                    drawBorder: false
                                },
                                ticks: { 
                                    stepSize: 1, 
                                    color: '#94a3b8',
                                    font: { family: "'Inter', sans-serif", size: 12 }
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                backgroundColor: 'rgba(15, 23, 42, 0.9)',
                                titleColor: '#fff',
                                bodyColor: '#cbd5e1',
                                borderColor: 'rgba(255,255,255,0.1)',
                                borderWidth: 1,
                                padding: 12,
                                displayColors: false,
                                callbacks: {
                                    label: function(context) {
                                        return context.parsed.y + ' Akun';
                                    }
                                }
                            }
                        }
                    }
                });
            });
        </script>
    </div>
</x-app-layout>

