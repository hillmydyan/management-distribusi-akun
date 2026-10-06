<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Manajemen Akun Kurma') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Global CSS -->
        <style>
            body {
                font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
                background: #0a0a12;
                color-scheme: dark;
            }

            ::-webkit-scrollbar { width: 10px; height: 10px; }
            ::-webkit-scrollbar-track { background: transparent; }
            ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 999px; }
            ::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.2); }

            input[type="date"] { color-scheme: dark; }
        </style>

        <!-- Scripts -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
        @livewireScripts
    </head>
    <body class="bg-[#0a0a12] text-slate-200 min-h-screen antialiased">
        
        <!-- Aurora Background -->
        <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
            <div class="absolute -top-40 -left-40 w-[500px] h-[500px] rounded-full bg-indigo-600/20 blur-[120px]"></div>
            <div class="absolute top-0 right-[15%] w-[400px] h-[400px] rounded-full bg-sky-500/10 blur-[120px]"></div>
            <div class="absolute bottom-[-20%] left-[30%] w-[600px] h-[400px] rounded-full bg-violet-600/10 blur-[140px]"></div>
        </div>

        @include('layouts.navigation')

        <!-- Page Heading -->
        @if (isset($header))
            <header class="border-b border-white/[0.06] bg-[#0a0a12]/70 backdrop-blur-xl">
                <div class="max-w-[1600px] mx-auto py-6 px-6">
                    {{ $header }}
                </div>
            </header>
        @endif

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>
    </body>
</html>
