<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'HoK Build Guide') }}</title>

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased bg-brand-dark text-slate-100 min-h-screen flex flex-col selection:bg-brand-neon selection:text-brand-dark relative overflow-x-hidden">
        <!-- Ambient glowing backgrounds -->
        <div class="fixed top-0 left-0 right-0 h-[600px] bg-gradient-to-b from-cyan-950/10 via-transparent to-transparent pointer-events-none z-0"></div>
        <div class="fixed top-1/4 left-1/10 w-96 h-96 bg-brand-neon/5 rounded-full blur-3xl pointer-events-none z-0"></div>
        <div class="fixed bottom-1/4 right-1/10 w-[500px] h-[500px] bg-purple-500/5 rounded-full blur-3xl pointer-events-none z-0"></div>

        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-8 sm:pt-0 bg-grid-pattern relative z-10 px-4">
            <div class="mb-8 text-center">
                <a href="/" class="flex flex-col items-center space-y-2">
                    <span class="text-3xl font-display font-extrabold tracking-widest bg-gradient-to-r from-brand-neon via-yellow-400 to-cyan-400 bg-clip-text text-transparent drop-shadow-lg">
                        HOK GUIDE
                    </span>
                </a>
                <p class="text-3xs font-mono-gaming uppercase tracking-widest text-slate-400 mt-2">Honor of Kings Tactical Database</p>
            </div>

            <div class="w-full sm:max-w-md glass-panel-neon p-8 rounded-2xl shadow-2xl relative overflow-hidden">
                <!-- Glowing Top Accent Line -->
                <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-brand-neon to-transparent"></div>

                {{ $slot }}
            </div>
        </div>
    </body>
</html>
