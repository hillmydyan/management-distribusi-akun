<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>App Manajemen Akun</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body {
                font-family: 'Inter', sans-serif;
                background-color: #0B0F19;
                color: #e2e8f0;
            }
            .aurora-bg {
                position: fixed;
                top: 0; left: 0; right: 0; bottom: 0;
                overflow: hidden;
                z-index: -1;
                pointer-events: none;
                background: #0B0F19;
            }
            .aurora-bg::before, .aurora-bg::after {
                content: '';
                position: absolute;
                width: 800px;
                height: 800px;
                border-radius: 50%;
                filter: blur(150px);
                opacity: 0.15;
                animation: float 20s infinite alternate ease-in-out;
            }
            .aurora-bg::before {
                background: #4f46e5;
                top: -200px;
                left: -200px;
            }
            .aurora-bg::after {
                background: #0ea5e9;
                bottom: -200px;
                right: -200px;
                animation-delay: -10s;
            }
            @keyframes float {
                0% { transform: translate(0, 0) scale(1); }
                100% { transform: translate(100px, 100px) scale(1.1); }
            }
        </style>
    </head>
    <body class="antialiased selection:bg-indigo-500/30 selection:text-indigo-200">
        <div class="aurora-bg"></div>

        <nav class="fixed top-0 w-full z-50 border-b border-white/[0.05] bg-white/[0.02] backdrop-blur-md">
            <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-600 to-blue-500 flex items-center justify-center shadow-[0_0_20px_rgba(99,102,241,0.4)]">
                        <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <span class="text-xl font-bold text-white tracking-tight">App Manajemen</span>
                </div>
                
                <div class="flex items-center gap-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-sm font-medium text-slate-300 hover:text-white transition-colors">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-medium text-slate-300 hover:text-white transition-colors">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-white/[0.08] hover:bg-white/[0.12] ring-1 ring-white/10 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-all">Register</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </nav>

        <main class="min-h-screen flex flex-col items-center justify-center pt-20 px-6 text-center">
            <div class="inline-flex items-center gap-2 bg-indigo-500/10 text-indigo-300 border border-indigo-500/20 rounded-full px-4 py-1.5 text-sm font-medium mb-8">
                <span class="relative flex h-2 w-2">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
                </span>
                Sistem Manajemen Terpadu
            </div>
            
            <h1 class="text-5xl md:text-7xl font-extrabold tracking-tight mb-6 max-w-4xl">
                <span class="block text-white mb-2">Kelola Akun dengan</span>
                <span class="bg-gradient-to-r from-indigo-400 via-blue-400 to-emerald-400 bg-clip-text text-transparent">Lebih Efisien</span>
            </h1>
            
            <p class="text-lg text-slate-400 max-w-2xl mb-12 leading-relaxed">
                Platform terpusat untuk Staff, HR, Operasional, dan Super Admin dalam mengelola lifecycle akun iklan, perangkat, dan distribusi ke tim Marketing.
            </p>
            
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-indigo-500 to-blue-500 hover:from-indigo-400 hover:to-blue-400 text-white font-semibold text-lg px-8 py-4 rounded-2xl shadow-[0_0_30px_rgba(99,102,241,0.4)] hover:shadow-[0_0_40px_rgba(99,102,241,0.6)] active:scale-[0.98] transition-all duration-200">
                        Masuk ke Dashboard
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-indigo-500 to-blue-500 hover:from-indigo-400 hover:to-blue-400 text-white font-semibold text-lg px-8 py-4 rounded-2xl shadow-[0_0_30px_rgba(99,102,241,0.4)] hover:shadow-[0_0_40px_rgba(99,102,241,0.6)] active:scale-[0.98] transition-all duration-200">
                        Log in Sekarang
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                @endauth
            @endif

        </main>
    </body>
</html>
