@extends('layouts.app')

@section('title', 'My Dashboard - HOK Build Guide')

@section('content')
<div class="bg-brand-dark min-h-screen py-10 relative">
    {{-- Ambient light background decoration --}}
    <div class="absolute top-0 left-0 w-96 h-96 bg-brand-neon/3 blur-[120px] rounded-full pointer-events-none"></div>
    <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-cyan-500/3 blur-[140px] rounded-full pointer-events-none"></div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <!-- Welcome -->
        <div class="mb-10">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-px h-6 bg-gradient-to-b from-brand-neon to-transparent"></div>
                <span class="text-3xs font-mono-gaming font-bold text-brand-neon uppercase tracking-[0.2em]">User Center</span>
            </div>
            <h1 class="text-3xl font-extrabold text-white tracking-tight font-gaming">Selamat datang, <span class="text-brand-neon">{{ auth()->user()->name }}</span> 👋</h1>
            <p class="text-slate-400 text-sm mt-2">Kelola build, pantau aktivitas, dan lihat statistik akunmu.</p>
        </div>

        <!-- Stats Row -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
            @foreach([
                ['label' => 'Total Builds', 'value' => $stats['total_builds'], 'icon' => '📋', 'color' => 'text-brand-neon'],
                ['label' => 'Published', 'value' => $stats['published_builds'], 'icon' => '✅', 'color' => 'text-emerald-400'],
                ['label' => 'Total Likes', 'value' => $stats['total_likes'], 'icon' => '❤️', 'color' => 'text-red-400'],
                ['label' => 'Total Views', 'value' => $stats['total_views'], 'icon' => '👁', 'color' => 'text-cyan-400'],
            ] as $stat)
            <div class="glass-panel p-5 rounded-2xl shadow-md border border-white/5 relative overflow-hidden group hover:border-white/10 transition">
                <div class="text-2xl mb-2">{{ $stat['icon'] }}</div>
                <div class="text-2xl font-black {{ $stat['color'] }} font-gaming">{{ number_format($stat['value']) }}</div>
                <div class="text-3xs text-slate-500 font-mono-gaming uppercase tracking-wider mt-1">{{ $stat['label'] }}</div>
            </div>
            @endforeach
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- My Builds -->
            <div class="lg:col-span-2">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-lg font-extrabold text-white font-gaming uppercase tracking-wider">My Builds</h2>
                    <a href="{{ route('builds.create') }}" class="px-4 py-2 bg-brand-neon hover:bg-brand-neon/90 text-brand-dark font-extrabold uppercase font-mono-gaming tracking-wider text-3xs rounded-xl transition duration-300 shadow-lg shadow-brand-neon/15">+ New Build</a>
                </div>

                @forelse($myBuilds as $build)
                <div class="glass-panel p-5 rounded-2xl mb-3 flex items-center justify-between gap-4 border border-white/5 shadow hover:border-white/10 transition">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-lg border border-white/10 bg-brand-dark overflow-hidden shrink-0">
                            @if($build->hero->image)
                                <img src="{{ $build->hero->image_url }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-700 bg-slate-900 font-black text-lg">{{ substr($build->hero->name,0,1) }}</div>
                            @endif
                        </div>
                        <div>
                            <a href="{{ route('builds.show', $build->slug) }}" class="font-bold text-slate-100 hover:text-brand-neon text-sm transition leading-tight">{{ $build->title }}</a>
                            <div class="text-3xs text-slate-500 font-mono-gaming uppercase tracking-wider mt-1">{{ $build->hero->name }} · {{ $build->views_count }} views · {{ $build->likes_count }} likes</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <span class="text-[0.55rem] font-bold px-2 py-0.5 rounded-lg font-mono-gaming uppercase tracking-wider {{ $build->is_approved ? 'bg-emerald-950/40 text-emerald-400 border border-emerald-700/30' : 'bg-yellow-950/40 text-yellow-400 border border-yellow-700/30' }}">
                            {{ $build->is_approved ? 'Published' : 'Pending' }}
                        </span>
                        <a href="{{ route('builds.edit', $build->slug) }}" class="text-3xs font-extrabold text-slate-400 hover:text-brand-neon font-mono-gaming uppercase tracking-wider transition">Edit</a>
                        <form method="POST" action="{{ route('builds.destroy', $build->slug) }}" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE')
                            <button class="text-3xs font-extrabold text-slate-600 hover:text-red-400 font-mono-gaming uppercase tracking-wider transition">Del</button>
                        </form>
                    </div>
                </div>
                @empty
                <div class="glass-panel p-12 rounded-2xl text-center border border-white/5">
                    <p class="text-slate-500 text-sm mb-4 font-mono-gaming">Kamu belum memiliki build apapun.</p>
                    <a href="{{ route('builds.create') }}" class="inline-flex items-center gap-2.5 px-6 py-3 bg-brand-neon hover:bg-brand-neon/90 text-brand-dark font-extrabold uppercase font-mono-gaming tracking-wider text-3xs rounded-xl transition duration-300">Buat Build Pertama</a>
                </div>
                @endforelse

                <div class="mt-4">{{ $myBuilds->links() }}</div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">

                <!-- Profile Card -->
                <div class="glass-panel p-6 rounded-2xl text-center border border-white/5 shadow-md">
                    <img src="{{ auth()->user()->avatar_url }}" class="w-16 h-16 rounded-full mx-auto border-2 border-brand-neon/30 mb-3 shadow-md">
                    <h3 class="font-extrabold text-white font-gaming uppercase tracking-wide">{{ auth()->user()->name }}</h3>
                    <p class="text-3xs text-slate-500 font-mono-gaming uppercase tracking-wider mt-1">{{ auth()->user()->email }}</p>
                    <div class="flex flex-wrap justify-center gap-1.5 mt-4">
                        @foreach(auth()->user()->getRoleNames() as $role)
                            <span class="text-4xs font-bold px-2 py-0.5 rounded-lg bg-brand-neon/10 border border-brand-neon/20 text-brand-neon font-mono-gaming uppercase tracking-wider">{{ $role }}</span>
                        @endforeach
                    </div>
                    <a href="{{ route('profile.edit') }}" class="mt-5 inline-block text-3xs font-extrabold text-slate-400 hover:text-brand-neon font-mono-gaming uppercase tracking-widest transition duration-200">Edit Profile &rarr;</a>
                </div>

                <!-- Quick Links -->
                <div class="glass-panel p-6 rounded-2xl border border-white/5 shadow-md">
                    <h3 class="text-3xs font-extrabold text-slate-500 uppercase tracking-widest font-mono-gaming mb-4 pb-1 border-b border-white/5">Quick Links</h3>
                    <div class="space-y-2">
                        <a href="{{ route('builds.create') }}" class="flex items-center justify-between text-xs font-semibold text-brand-neon hover:text-brand-neon/80 transition py-1 font-mono-gaming uppercase tracking-wider">+ Create New Build <span>&rarr;</span></a>
                        <a href="{{ route('heroes.index') }}" class="flex items-center justify-between text-xs font-semibold text-slate-400 hover:text-white transition py-1 font-mono-gaming uppercase tracking-wider">Browse Heroes <span>&rarr;</span></a>
                        <a href="{{ route('tierlist.index') }}" class="flex items-center justify-between text-xs font-semibold text-slate-400 hover:text-white transition py-1 font-mono-gaming uppercase tracking-wider">Meta Tier List <span>&rarr;</span></a>
                        @if(auth()->user()->hasRole(['admin','editor']))
                            <hr class="border-white/5 mt-2 mb-2">
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-between text-xs font-semibold text-cyan-400 hover:text-cyan-300 transition py-1 font-mono-gaming uppercase tracking-wider">Admin Panel <span>&rarr;</span></a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    </div>
</div>
@endsection
