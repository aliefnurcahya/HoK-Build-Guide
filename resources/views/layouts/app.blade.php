<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'HoK Build Guide Platform')</title>

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Alpine.js -->
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    </head>
    <body class="antialiased bg-brand-dark text-slate-100 min-h-screen flex flex-col selection:bg-brand-neon selection:text-brand-dark relative overflow-x-hidden">
        <!-- Ambient glowing backgrounds -->
        <div class="fixed top-0 left-0 right-0 h-[600px] bg-gradient-to-b from-cyan-950/10 via-transparent to-transparent pointer-events-none z-0"></div>
        <div class="fixed top-1/4 left-1/10 w-96 h-96 bg-brand-neon/5 rounded-full blur-3xl pointer-events-none z-0"></div>
        <div class="fixed bottom-1/4 right-1/10 w-[500px] h-[500px] bg-purple-500/5 rounded-full blur-3xl pointer-events-none z-0"></div>

        <!-- Navigation -->
        <nav class="bg-brand-dark/80 backdrop-blur-md border-b border-white/5 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <!-- Logo -->
                        <a href="{{ route('home') }}" class="flex-shrink-0 flex items-center space-x-2">
                            <span class="text-xl font-display font-extrabold tracking-widest bg-gradient-to-r from-brand-neon via-yellow-400 to-cyan-400 bg-clip-text text-transparent drop-shadow">
                                HOK GUIDE
                            </span>
                        </a>

                        <!-- Navigation Links -->
                        <div class="hidden sm:-my-px sm:ml-10 sm:flex sm:space-x-6 h-full font-mono-gaming text-xs tracking-wider uppercase">
                            <a href="{{ route('home') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('home') ? 'text-brand-neon border-brand-neon' : 'text-slate-400 border-transparent hover:text-slate-200 hover:border-slate-800' }} transition">
                                Home
                            </a>
                            <a href="{{ route('heroes.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('heroes.*') ? 'text-brand-neon border-brand-neon' : 'text-slate-400 border-transparent hover:text-slate-200 hover:border-slate-800' }} transition">
                                Heroes
                            </a>
                            <a href="{{ route('builds.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('builds.index') || request()->routeIs('builds.show') ? 'text-brand-neon border-brand-neon' : 'text-slate-400 border-transparent hover:text-slate-200 hover:border-slate-800' }} transition">
                                Builds
                            </a>
                            <a href="{{ route('tierlist.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('tierlist.*') ? 'text-brand-neon border-brand-neon' : 'text-slate-400 border-transparent hover:text-slate-200 hover:border-slate-800' }} transition">
                                Tier List
                            </a>
                            <a href="{{ route('patch-notes.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('patch-notes.*') ? 'text-brand-neon border-brand-neon' : 'text-slate-400 border-transparent hover:text-slate-200 hover:border-slate-800' }} transition">
                                Patch Notes
                            </a>
                        </div>
                    </div>

                    <div class="flex items-center space-x-4">
                        @auth
                            <!-- Admin/Editor Panel Access -->
                            @if(auth()->user()->hasRole(['admin', 'editor']))
                                <a href="{{ route('admin.dashboard') }}" class="hidden md:inline-flex items-center px-3 py-1.5 border border-brand-neon/30 rounded-md text-3xs font-extrabold uppercase tracking-widest text-brand-neon hover:bg-brand-neon hover:text-brand-dark transition duration-300">
                                    Admin Panel
                                </a>
                            @endif

                            <a href="{{ route('builds.create') }}" class="inline-flex items-center px-4 py-2 bg-brand-neon hover:bg-brand-neon/90 text-brand-dark font-extrabold rounded-lg text-xs uppercase tracking-wider transition duration-300 shadow-lg shadow-brand-neon/10 hover:shadow-brand-neon/25">
                                Create Build
                            </a>

                            <!-- User Dropdown -->
                            <div class="relative" x-data="{ open: false }">
                                <button @click="open = !open" class="flex items-center text-xs font-mono-gaming uppercase tracking-wider rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-neon focus:ring-offset-brand-dark">
                                    <img class="h-8 w-8 rounded-full border border-slate-700 object-cover" src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}">
                                    <span class="ml-2 text-slate-300 hover:text-slate-100 hidden sm:inline">{{ auth()->user()->name }}</span>
                                </button>

                                <div x-show="open" @click.away="open = false" x-transition class="absolute right-0 mt-2 w-48 bg-brand-dark border border-white/5 rounded-lg shadow-xl py-1 z-50">
                                    <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white transition">Dashboard</a>
                                    @if(auth()->user()->hasRole(['admin', 'editor']))
                                        <a href="{{ route('admin.dashboard') }}" class="block md:hidden px-4 py-2 text-sm text-brand-neon hover:bg-slate-800 hover:text-white transition">Admin Panel</a>
                                    @endif
                                    <hr class="border-white/5">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-slate-800 hover:text-red-300 transition">Logout</button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="text-slate-400 hover:text-white font-mono-gaming text-xs uppercase tracking-wider transition">Login</a>
                            <a href="{{ route('register') }}" class="bg-white/5 hover:bg-white/10 text-brand-neon px-4 py-2 rounded-lg text-xs font-extrabold border border-brand-neon/20 hover:border-brand-neon/40 transition duration-300 uppercase tracking-wider">Register</a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <!-- Alert Notification -->
        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                <div class="bg-emerald-950/80 border border-emerald-500/30 text-emerald-400 px-4 py-3 rounded-lg flex justify-between items-center shadow-lg">
                    <span>{{ session('success') }}</span>
                    <button @click="show = false" class="text-emerald-400 hover:text-white font-bold">&times;</button>
                </div>
            </div>
        @endif
        @if(session('error'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                <div class="bg-rose-950/80 border border-rose-500/30 text-rose-400 px-4 py-3 rounded-lg flex justify-between items-center shadow-lg">
                    <span>{{ session('error') }}</span>
                    <button @click="show = false" class="text-rose-400 hover:text-white font-bold">&times;</button>
                </div>
            </div>
        @endif

        <!-- Page Content -->
        <main class="flex-grow">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-brand-dark border-t border-white/5 text-slate-400 py-12 relative z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div>
                        <span class="text-xl font-display font-extrabold tracking-widest bg-gradient-to-r from-brand-neon via-yellow-400 to-cyan-400 bg-clip-text text-transparent">
                            HOK GUIDE
                        </span>
                        <p class="mt-4 text-xs text-slate-500 leading-relaxed font-mono-gaming">
                            Komunitas web & platform guide terlengkap untuk game Honor of Kings di Indonesia. Bagikan strategi andalanmu dan jadilah Raja!
                        </p>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-slate-200 uppercase tracking-widest font-mono-gaming mb-4">Quick Links</h4>
                        <ul class="space-y-2 text-xs font-mono-gaming">
                            <li><a href="{{ route('heroes.index') }}" class="hover:text-brand-neon transition font-semibold">Explore Heroes</a></li>
                            <li><a href="{{ route('builds.index') }}" class="hover:text-brand-neon transition font-semibold">Community Builds</a></li>
                            <li><a href="{{ route('tierlist.index') }}" class="hover:text-brand-neon transition font-semibold">Latest Meta Tierlist</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-slate-200 uppercase tracking-widest font-mono-gaming mb-4">Community</h4>
                        <ul class="space-y-2 text-xs font-mono-gaming">
                            <li><a href="#" class="hover:text-brand-neon transition font-semibold font-semibold">Join Discord</a></li>
                            <li><a href="#" class="hover:text-brand-neon transition font-semibold font-semibold">Facebook Group</a></li>
                            <li><a href="#" class="hover:text-brand-neon transition font-semibold font-semibold">YouTube Guides</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-slate-200 uppercase tracking-widest font-mono-gaming mb-4">Legal</h4>
                        <p class="text-3xs text-slate-600 leading-relaxed font-mono-gaming">
                            This website is a community project and is not affiliated with Tencent Games, Level Infinite, or TiMi Studio Group.
                        </p>
                    </div>
                </div>
                <div class="mt-8 pt-8 border-t border-white/5 text-center text-3xs text-slate-600 font-mono-gaming">
                    <p>&copy; {{ date('Y') }} HOK Build Guide Platform. All rights reserved.</p>
                </div>
            </div>
        </footer>

        @stack('scripts')
    </body>
</html>
