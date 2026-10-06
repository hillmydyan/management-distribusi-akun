<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'App Manajemen Akun') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body {
                font-family: 'Inter', sans-serif;
                background-color: #0B0F19; /* Deep dark blue background */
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
                width: 600px;
                height: 600px;
                border-radius: 50%;
                filter: blur(120px);
                opacity: 0.15;
                animation: float 20s infinite alternate ease-in-out;
            }
            .aurora-bg::before {
                background: #4f46e5; /* Indigo */
                top: -100px;
                left: -100px;
            }
            .aurora-bg::after {
                background: #0ea5e9; /* Light blue */
                bottom: -100px;
                right: -100px;
                animation-delay: -10s;
            }
            @keyframes float {
                0% { transform: translate(0, 0) scale(1); }
                100% { transform: translate(50px, 50px) scale(1.1); }
            }
        </style>
    </head>
    <body class="antialiased selection:bg-indigo-500/30 selection:text-indigo-200 min-h-screen flex items-center justify-center p-6">
        <div class="aurora-bg"></div>

        <div class="w-full max-w-md">
            <div class="flex justify-center mb-8">
                <a href="/" class="flex items-center gap-3 group">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-indigo-600 to-blue-500 flex items-center justify-center shadow-[0_0_20px_rgba(99,102,241,0.4)] group-hover:shadow-[0_0_30px_rgba(99,102,241,0.6)] transition-all duration-300">
                        <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <span class="text-2xl font-bold bg-gradient-to-r from-white to-slate-400 bg-clip-text text-transparent group-hover:to-white transition-colors duration-300">
                        App Manajemen
                    </span>
                </a>
            </div>

            <div class="bg-white/[0.03] backdrop-blur-md ring-1 ring-white/[0.08] rounded-3xl p-8 shadow-2xl relative overflow-hidden">
                <!-- Inner glow -->
                <div class="absolute -top-24 -right-24 w-48 h-48 bg-indigo-500/20 rounded-full blur-[60px] pointer-events-none"></div>
                <div class="relative z-10">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
