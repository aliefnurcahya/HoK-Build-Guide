<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'Admin Dashboard - HOK Guide')</title>

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Alpine.js -->
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
        @stack('head')
    </head>
    <body class="antialiased bg-slate-950 text-slate-100 min-h-screen flex selection:bg-amber-500 selection:text-slate-950">
        <!-- Sidebar Navigation -->
        <aside class="w-64 bg-slate-900 border-r border-slate-800 flex flex-col shrink-0">
            <!-- Sidebar Header -->
            <div class="h-16 flex items-center px-6 border-b border-slate-800">
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    <span class="text-lg font-black tracking-wider bg-gradient-to-r from-amber-400 to-amber-600 bg-clip-text text-transparent">
                        HOK ADMIN
                    </span>
                </a>
            </div>

            <!-- User Bio -->
            <div class="p-4 border-b border-slate-800 flex items-center space-x-3">
                <img class="h-10 w-10 rounded-full border border-slate-700 object-cover" src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}">
                <div>
                    <h4 class="font-bold text-sm text-slate-200 truncate w-36">{{ auth()->user()->name }}</h4>
                    <span class="text-xs text-amber-400 font-semibold capitalize">{{ auth()->user()->role }}</span>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-grow p-4 space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-amber-500 text-slate-950' : 'text-slate-400 hover:bg-slate-800 hover:text-slate-100' }}">
                    Dashboard
                </a>

                <div class="pt-4 pb-2 text-xs font-bold text-slate-600 uppercase tracking-wider px-4">Master Data</div>
                
                <a href="{{ route('admin.heroes.index') }}" class="flex items-center px-4 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.heroes.*') ? 'bg-slate-800 text-amber-400 border-l-2 border-amber-500' : 'text-slate-400 hover:bg-slate-800/50 hover:text-slate-100' }}">
                    Manage Heroes
                </a>
                <a href="{{ route('admin.items.index') }}" class="flex items-center px-4 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.items.*') ? 'bg-slate-800 text-amber-400 border-l-2 border-amber-500' : 'text-slate-400 hover:bg-slate-800/50 hover:text-slate-100' }}">
                    Manage Items
                </a>
                <a href="{{ route('admin.arcanas.index') }}" class="flex items-center px-4 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.arcanas.*') ? 'bg-slate-800 text-amber-400 border-l-2 border-amber-500' : 'text-slate-400 hover:bg-slate-800/50 hover:text-slate-100' }}">
                    Manage Arcanas
                </a>
                <a href="{{ route('admin.battle-spells.index') }}" class="flex items-center px-4 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.battle-spells.*') ? 'bg-slate-800 text-amber-400 border-l-2 border-amber-500' : 'text-slate-400 hover:bg-slate-800/50 hover:text-slate-100' }}">
                    Battle Spells
                </a>

                <div class="pt-4 pb-2 text-xs font-bold text-slate-600 uppercase tracking-wider px-4">Content</div>

                <a href="{{ route('admin.tierlists.index') }}" class="flex items-center px-4 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.tierlists.*') ? 'bg-slate-800 text-amber-400 border-l-2 border-amber-500' : 'text-slate-400 hover:bg-slate-800/50 hover:text-slate-100' }}">
                    Tier Lists
                </a>
                <a href="{{ route('admin.patch-notes.index') }}" class="flex items-center px-4 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.patch-notes.*') ? 'bg-slate-800 text-amber-400 border-l-2 border-amber-500' : 'text-slate-400 hover:bg-slate-800/50 hover:text-slate-100' }}">
                    Patch Notes
                </a>

                @if(auth()->user()->hasRole('admin'))
                    <div class="pt-4 pb-2 text-xs font-bold text-slate-600 uppercase tracking-wider px-4">Administration</div>

                    <a href="{{ route('admin.builds.index') }}" class="flex items-center px-4 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.builds.*') ? 'bg-slate-800 text-amber-400 border-l-2 border-amber-500' : 'text-slate-400 hover:bg-slate-800/50 hover:text-slate-100' }}">
                        Build Moderation
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.users.*') ? 'bg-slate-800 text-amber-400 border-l-2 border-amber-500' : 'text-slate-400 hover:bg-slate-800/50 hover:text-slate-100' }}">
                        Manage Users
                    </a>
                @endif
            </nav>

            <!-- Back to Public page -->
            <div class="p-4 border-t border-slate-800 space-y-2">
                <a href="{{ route('home') }}" class="flex items-center justify-center px-4 py-2 border border-slate-700 hover:border-slate-500 text-xs font-bold text-slate-300 hover:text-white rounded-lg transition duration-200">
                    &larr; View Public Platform
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-center px-4 py-2 bg-red-950/30 hover:bg-red-900 border border-red-500/30 text-red-400 hover:text-white font-bold rounded-lg text-xs transition duration-200">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-grow flex flex-col overflow-y-auto">
            <!-- Header bar -->
            <header class="h-16 bg-slate-900 border-b border-slate-800 flex items-center justify-between px-8 sticky top-0 z-10">
                <h2 class="text-xl font-bold text-slate-200">@yield('page_title', 'Admin Dashboard')</h2>
                <div class="text-sm text-slate-400">
                    {{ now()->format('l, d F Y') }}
                </div>
            </header>

            <!-- Alert Notification -->
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="px-8 mt-4">
                    <div class="bg-emerald-950/80 border border-emerald-500/30 text-emerald-400 px-4 py-3 rounded-lg flex justify-between items-center shadow-lg">
                        <span>{{ session('success') }}</span>
                        <button @click="show = false" class="text-emerald-400 hover:text-white font-bold">&times;</button>
                    </div>
                </div>
            @endif
            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="px-8 mt-4">
                    <div class="bg-rose-950/80 border border-rose-500/30 text-rose-400 px-4 py-3 rounded-lg flex justify-between items-center shadow-lg">
                        <span>{{ session('error') }}</span>
                        <button @click="show = false" class="text-rose-400 hover:text-white font-bold">&times;</button>
                    </div>
                </div>
            @endif

            <!-- Main view container -->
            <main class="p-8 flex-grow">
                @yield('content')
            </main>
        </div>
        @stack('scripts')
    </body>
</html>
