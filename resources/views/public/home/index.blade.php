@extends('layouts.app')

@section('title', 'HOK Build Guide - Master the Meta | Honor of Kings')

@section('content')

{{-- ══════════════════════════════════════════════════════════════════════
     HERO SECTION – Full-viewport cinematic landing
═══════════════════════════════════════════════════════════════════════ --}}
<section class="relative min-h-screen flex items-center overflow-hidden bg-brand-dark border-b border-white/5 z-10" aria-label="Hero Banner">

    {{-- Background image --}}
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/hero-bg.jpg') }}"
             alt=""
             class="w-full h-full object-cover object-center opacity-20 scale-110 pointer-events-none"
             aria-hidden="true">
        {{-- Dark vignettes --}}
        <div class="absolute inset-0 bg-gradient-to-r from-brand-dark via-brand-dark/85 to-brand-dark/30"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-brand-dark via-transparent to-transparent"></div>
        <div class="absolute inset-0 bg-grid-pattern opacity-[0.03] pointer-events-none"></div>
    </div>

    {{-- Animated orbital rings (right side) --}}
    <div class="absolute top-1/2 right-0 translate-x-1/3 -translate-y-1/2 w-[700px] h-[700px] hidden xl:block z-0 pointer-events-none">
        <div class="orbital-ring absolute inset-0" style="animation-duration:55s;"></div>
        <div class="orbital-ring-reverse absolute inset-[12%]" style="animation-duration:75s;"></div>
        <div class="absolute inset-[30%] rounded-full bg-brand-neon/5 blur-3xl animate-pulse-slow"></div>
    </div>

    {{-- Glow blobs --}}
    <div class="absolute bottom-0 left-0 w-[600px] h-[300px] bg-brand-neon/4 blur-[120px] rounded-full pointer-events-none z-0"></div>
    <div class="absolute top-0 right-0 w-[400px] h-[400px] bg-purple-500/5 blur-[100px] rounded-full pointer-events-none z-0"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full pt-24 pb-32">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">

            {{-- ── LEFT CONTENT ──────────────────────────────────── --}}
            <div class="lg:col-span-7 space-y-7">
                {{-- Label badge --}}
                <div class="inline-flex items-center gap-2 px-3 py-1.5 border border-brand-neon/25 bg-brand-neon/8 text-brand-neon rounded-full">
                    <span class="w-1.5 h-1.5 rounded-full bg-brand-neon animate-pulse"></span>
                    <span class="text-3xs font-mono-gaming font-extrabold uppercase tracking-[0.2em]">Live Meta — Season 2026</span>
                </div>

                {{-- Main headline --}}
                <div>
                    <h1 class="text-5xl sm:text-6xl lg:text-7xl font-black leading-[0.95] tracking-tight uppercase font-display">
                        <span class="block text-white">Master</span>
                        <span class="block mt-1">
                            <span class="bg-gradient-to-r from-brand-neon via-yellow-300 to-cyan-400 bg-clip-text text-transparent drop-shadow">the Meta</span>
                        </span>
                        <span class="block text-slate-300 text-4xl sm:text-5xl lg:text-6xl mt-2">of Honor of Kings</span>
                    </h1>
                </div>

                <p class="text-sm sm:text-base text-slate-400 max-w-lg leading-relaxed">
                    Build guide, tier list, dan item rekomendasi terlengkap untuk semua hero Honor of Kings. Diperbarui setiap patch oleh komunitas pro player Indonesia.
                </p>

                {{-- CTA Buttons --}}
                <div class="flex flex-wrap gap-3 pt-1">
                    <a href="{{ route('heroes.index') }}"
                       id="hero-explore-btn"
                       class="group inline-flex items-center gap-2.5 bg-brand-neon hover:bg-brand-neon/90 text-brand-dark font-extrabold uppercase font-mono-gaming tracking-wider py-3.5 px-7 rounded-xl text-xs shadow-lg shadow-brand-neon/20 hover:shadow-brand-neon/40 transition duration-300">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        Explore Heroes
                    </a>
                    <a href="{{ route('tierlist.index') }}"
                       class="inline-flex items-center gap-2.5 bg-transparent hover:bg-white/5 text-slate-200 border border-white/15 hover:border-white/30 font-bold uppercase font-mono-gaming tracking-wider py-3.5 px-7 rounded-xl text-xs transition duration-300">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        Tier List
                    </a>
                    @auth
                        <a href="{{ route('builds.create') }}"
                           class="inline-flex items-center gap-2.5 bg-transparent hover:bg-brand-neon/10 text-brand-neon border border-brand-neon/25 hover:border-brand-neon font-bold uppercase font-mono-gaming tracking-wider py-3.5 px-7 rounded-xl text-xs transition duration-300">
                            + Create Build
                        </a>
                    @endauth
                </div>

                {{-- Stats row --}}
                <div class="flex flex-wrap gap-6 pt-4 border-t border-white/5">
                    @php
                        $stats = [
                            ['val' => '38+',  'label' => 'Heroes',   'color' => 'text-brand-neon'],
                            ['val' => '40+',  'label' => 'Items',    'color' => 'text-cyan-400'],
                            ['val' => '100+', 'label' => 'Arcanas',  'color' => 'text-violet-400'],
                            ['val' => 'S5',   'label' => 'Season',   'color' => 'text-amber-400'],
                        ];
                    @endphp
                    @foreach($stats as $s)
                        <div class="text-left">
                            <div class="text-xl font-black font-display {{ $s['color'] }}">{{ $s['val'] }}</div>
                            <div class="text-3xs font-mono-gaming uppercase tracking-widest text-slate-500 mt-0.5">{{ $s['label'] }}</div>
                        </div>
                    @endforeach
                </div>

                {{-- Hero mini-cards --}}
                @if($heroes->count())
                <div class="hidden sm:block pt-2">
                    <div class="text-3xs font-mono-gaming font-bold text-slate-600 uppercase tracking-[0.2em] mb-3">Featured Champions</div>
                    <div class="grid grid-cols-6 gap-2 max-w-sm">
                        @foreach($heroes->take(6) as $hero)
                            <a href="{{ route('heroes.show', $hero->slug) }}"
                               class="group/mini glass-panel border border-white/5 hover:border-brand-neon/50 rounded-xl overflow-hidden transition duration-300 transform hover:-translate-y-1 shadow-lg">
                                <div class="aspect-[3/4] relative overflow-hidden bg-slate-900">
                                    <img src="{{ $hero->image_url }}" alt="{{ $hero->name }}"
                                         class="w-full h-full object-cover group-hover/mini:scale-110 transition duration-500">
                                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-transparent opacity-90"></div>
                                    <div class="absolute bottom-1 left-1 right-1">
                                        <span class="text-[0.45rem] font-mono-gaming font-extrabold text-brand-neon block uppercase leading-tight truncate">{{ $hero->name }}</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            {{-- ── RIGHT SIDE INFO PANEL ─────────────────────────── --}}
            <div class="hidden lg:flex lg:col-span-5 flex-col gap-4 items-end">
                {{-- Patch badge --}}
                <div class="glass-panel-neon px-5 py-4 rounded-2xl w-full max-w-xs shadow-xl">
                    <div class="text-3xs text-brand-neon font-mono-gaming font-bold uppercase tracking-widest mb-1">≫ Latest Patch</div>
                    <div class="text-2xl font-black text-white font-gaming">Patch 5.1</div>
                    <div class="text-3xs text-slate-400 font-mono-gaming mt-1">Balance Update — June 2026</div>
                    <a href="{{ route('patch-notes.index') }}" class="mt-3 flex items-center gap-1.5 text-3xs font-mono-gaming font-bold text-brand-neon uppercase tracking-widest hover:opacity-80 transition">
                        View notes
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>

                {{-- Tier list promo --}}
                @if($latestTierList)
                <div class="glass-panel px-5 py-4 rounded-2xl w-full max-w-xs shadow-xl border border-white/5">
                    <div class="text-3xs text-cyan-400 font-mono-gaming font-bold uppercase tracking-widest mb-1">≫ Meta Tier List</div>
                    <div class="text-sm font-bold text-white font-gaming line-clamp-2">{{ $latestTierList->title }}</div>
                    <div class="text-3xs text-slate-500 font-mono-gaming mt-1">Patch {{ $latestTierList->patch_version }}</div>
                    <a href="{{ route('tierlist.index') }}" class="mt-3 flex items-center gap-1.5 text-3xs font-mono-gaming font-bold text-cyan-400 uppercase tracking-widest hover:opacity-80 transition">
                        View tier list
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
                @endif

                {{-- Role quick-links --}}
                <div class="glass-panel px-5 py-4 rounded-2xl w-full max-w-xs shadow-xl border border-white/5">
                    <div class="text-3xs text-slate-500 font-mono-gaming font-bold uppercase tracking-widest mb-3">Browse by Role</div>
                    <div class="grid grid-cols-3 gap-1.5">
                        @foreach([
                            ['Tank',     'text-sky-400',     'border-sky-400/20',     'bg-sky-400/5'],
                            ['Fighter',  'text-orange-400',  'border-orange-400/20',  'bg-orange-400/5'],
                            ['Assassin', 'text-rose-400',    'border-rose-400/20',    'bg-rose-400/5'],
                            ['Mage',     'text-violet-400',  'border-violet-400/20',  'bg-violet-400/5'],
                            ['Marksman', 'text-amber-400',   'border-amber-400/20',   'bg-amber-400/5'],
                            ['Support',  'text-emerald-400', 'border-emerald-400/20', 'bg-emerald-400/5'],
                        ] as [$role, $tc, $bc, $bg])
                            <a href="{{ route('heroes.index') }}?role={{ $role }}"
                               class="flex items-center justify-center px-2 py-2 rounded-lg border {{ $bc }} {{ $bg }} {{ $tc }} text-[0.55rem] font-mono-gaming font-bold uppercase tracking-wider hover:brightness-125 transition duration-200">
                                {{ $role }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Scroll indicator --}}
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-20 hidden sm:block">
        <a href="#featured" class="flex flex-col items-center gap-2 group">
            <span class="text-3xs font-mono-gaming text-slate-600 uppercase tracking-widest group-hover:text-brand-neon transition">Scroll</span>
            <div class="w-8 h-8 border border-brand-neon/20 hover:border-brand-neon/60 bg-brand-dark rotate-45 flex items-center justify-center transition duration-300 group-hover:shadow-neon-sm">
                <svg class="w-3.5 h-3.5 text-brand-neon -rotate-45 group-hover:translate-y-0.5 transition duration-200" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>
        </a>
    </div>
</section>

{{-- ══════════════════════════════════════════════════════════════════════
     FEATURED HEROES SECTION
═══════════════════════════════════════════════════════════════════════ --}}
<section id="featured" class="py-24 bg-brand-dark relative z-10 border-b border-white/5" aria-label="Featured Heroes">
    {{-- Decorative blobs --}}
    <div class="absolute top-0 left-0 w-80 h-80 bg-brand-neon/3 blur-[100px] rounded-full pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Section header --}}
        <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between mb-12 gap-4">
            <div>
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-px h-6 bg-gradient-to-b from-brand-neon to-transparent"></div>
                    <span class="text-3xs font-mono-gaming font-bold text-brand-neon uppercase tracking-[0.2em]">Hero Database</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">Featured Champions</h2>
                <p class="text-slate-400 text-sm mt-2">Pilih hero andalanmu untuk melihat build terpopuler dan tier ranking.</p>
            </div>
            <a href="{{ route('heroes.index') }}"
               class="group inline-flex items-center gap-2 text-xs font-mono-gaming font-bold text-brand-neon hover:text-brand-neon/80 uppercase tracking-widest transition shrink-0">
                All {{ $heroes->count() > 6 ? '38' : $heroes->count() }} Heroes
                <svg class="w-4 h-4 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        {{-- Hero grid --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @foreach($heroes->take(12) as $hero)
                <x-hero-card :hero="$hero" />
            @endforeach
        </div>

        {{-- View all CTA --}}
        <div class="text-center mt-10">
            <a href="{{ route('heroes.index') }}"
               class="inline-flex items-center gap-2.5 px-8 py-3.5 border border-brand-neon/25 hover:border-brand-neon/60 text-brand-neon hover:bg-brand-neon/5 font-mono-gaming font-bold uppercase tracking-widest text-xs rounded-xl transition duration-300">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                View All 38 Heroes
            </a>
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════════════════════════════
     META SECTION – Tier list highlight
═══════════════════════════════════════════════════════════════════════ --}}
<section class="py-24 bg-gradient-to-b from-brand-dark via-brand-blue/40 to-brand-dark relative z-10 border-b border-white/5" aria-label="Meta Highlights">
    <div class="absolute inset-0 bg-grid-pattern opacity-[0.03] pointer-events-none"></div>
    <div class="absolute top-1/2 right-0 -translate-y-1/2 w-[500px] h-[500px] bg-cyan-500/4 blur-[120px] rounded-full pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

            {{-- Left: copy --}}
            <div class="space-y-6">
                <div class="flex items-center gap-3">
                    <div class="w-px h-6 bg-gradient-to-b from-cyan-400 to-transparent"></div>
                    <span class="text-3xs font-mono-gaming font-bold text-cyan-400 uppercase tracking-[0.2em]">Meta Intelligence</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-white leading-tight tracking-tight">
                    Analyze the Meta,<br>
                    <span class="text-cyan-400">Choose Your Champion</span>
                </h2>
                <p class="text-slate-400 text-sm leading-relaxed max-w-md">
                    Setiap patch membawa perubahan krusial. Pelajari hero mana yang sedang kuat, bandingkan stats, dan temukan counter-pick terbaik berdasarkan data komunitas.
                </p>

                {{-- Feature bullets --}}
                <ul class="space-y-3 text-sm">
                    @foreach([
                        ['Community tier voting per hero', 'text-brand-neon'],
                        ['Item & Arcana build guides', 'text-cyan-400'],
                        ['Patch note analysis setiap update', 'text-violet-400'],
                    ] as [$item, $color])
                        <li class="flex items-center gap-3 text-slate-300">
                            <svg class="w-4 h-4 {{ $color }} shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <span class="font-mono-gaming text-xs">{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>

                <div class="flex flex-wrap gap-3 pt-2">
                    <a href="{{ route('tierlist.index') }}" class="inline-flex items-center gap-2 bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-extrabold font-mono-gaming uppercase tracking-wider py-3 px-6 rounded-xl text-xs shadow-cyan transition duration-300">
                        View Tier List
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>
                    <a href="{{ route('patch-notes.index') }}" class="inline-flex items-center gap-2 bg-transparent border border-white/10 hover:border-white/25 text-slate-300 font-mono-gaming font-bold uppercase tracking-wider py-3 px-6 rounded-xl text-xs transition duration-300">
                        Patch Notes
                    </a>
                </div>
            </div>

            {{-- Right: Tier list card --}}
            <div>
                @if($latestTierList)
                    <div class="glass-panel-neon p-8 rounded-2xl relative overflow-hidden shadow-2xl shadow-brand-neon/5">
                        <div class="absolute -top-16 -right-16 w-56 h-56 bg-brand-neon/5 rounded-full blur-3xl pointer-events-none"></div>
                        <div class="flex items-start justify-between mb-6">
                            <div>
                                <span class="inline-block px-3 py-1 text-3xs font-mono-gaming font-extrabold tracking-widest border border-brand-neon/30 bg-brand-neon/10 text-brand-neon uppercase rounded-full">
                                    Patch {{ $latestTierList->patch_version }}
                                </span>
                                <h3 class="text-xl font-extrabold text-white mt-3 font-gaming line-clamp-2">{{ $latestTierList->title }}</h3>
                                @if($latestTierList->description)
                                    <p class="text-slate-400 text-xs mt-2 leading-relaxed line-clamp-3">{{ $latestTierList->description }}</p>
                                @endif
                            </div>
                        </div>

                        {{-- Tier row preview --}}
                        <div class="space-y-2 mb-6">
                            @foreach(['S' => 'from-red-500 to-orange-500', 'A' => 'from-amber-500 to-yellow-500', 'B' => 'from-cyan-500 to-blue-500'] as $tier => $gradient)
                                <div class="flex items-center gap-3">
                                    <span class="w-8 h-6 flex items-center justify-center rounded font-extrabold text-xs font-mono-gaming bg-gradient-to-r {{ $gradient }} text-white shrink-0">{{ $tier }}</span>
                                    <div class="flex-1 h-1.5 bg-white/5 rounded-full overflow-hidden">
                                        <div class="h-full bg-gradient-to-r {{ $gradient }} rounded-full opacity-60"
                                             style="width: {{ $tier === 'S' ? '45' : ($tier === 'A' ? '65' : '80') }}%">
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex items-center justify-between pt-4 border-t border-white/5">
                            <div class="flex items-center gap-2 text-xs font-mono-gaming text-slate-500">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                <span>by <strong class="text-slate-300">{{ $latestTierList->creator->name }}</strong></span>
                            </div>
                            <a href="{{ route('tierlist.show', $latestTierList->id) }}"
                               class="inline-flex items-center gap-1.5 text-3xs font-mono-gaming font-bold text-brand-neon hover:text-brand-neon/80 uppercase tracking-widest transition">
                                Full Tier List
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                @else
                    <div class="glass-panel p-10 rounded-2xl text-center border border-white/5">
                        <div class="w-16 h-16 rounded-2xl bg-slate-800/50 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-7 h-7 text-slate-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        </div>
                        <p class="text-slate-400 text-sm font-mono-gaming">Belum ada Tier List tersedia. Admin dapat menambahkannya melalui panel admin.</p>
                        <a href="{{ route('tierlist.index') }}" class="mt-4 inline-block text-xs font-mono-gaming font-bold text-brand-neon hover:underline uppercase tracking-widest">Browse Tier Lists →</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════════════════════════════
     LATEST BUILDS
═══════════════════════════════════════════════════════════════════════ --}}
@if($latestBuilds->count())
<section class="py-24 bg-brand-dark relative z-10 border-b border-white/5" aria-label="Latest Builds">
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-violet-500/4 blur-[120px] rounded-full pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between mb-12 gap-4">
            <div>
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-px h-6 bg-gradient-to-b from-violet-400 to-transparent"></div>
                    <span class="text-3xs font-mono-gaming font-bold text-violet-400 uppercase tracking-[0.2em]">Community Strategy</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">Latest Guides</h2>
                <p class="text-slate-400 text-sm mt-2">Build ter-update yang dirancang langsung oleh komunitas pemain.</p>
            </div>
            <a href="{{ route('builds.index') }}"
               class="group inline-flex items-center gap-2 text-xs font-mono-gaming font-bold text-violet-400 hover:text-violet-300 uppercase tracking-widest transition shrink-0">
                Browse All
                <svg class="w-4 h-4 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($latestBuilds->take(8) as $build)
                <x-build-card :build="$build" />
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ══════════════════════════════════════════════════════════════════════
     CALL TO ACTION
═══════════════════════════════════════════════════════════════════════ --}}
<section class="py-28 relative z-10 overflow-hidden bg-brand-dark" aria-label="Join Community">
    {{-- Background pattern --}}
    <div class="absolute inset-0 bg-hex-pattern opacity-[0.03] pointer-events-none"></div>
    <div class="absolute inset-0 bg-gradient-to-br from-brand-neon/5 via-transparent to-cyan-500/5 pointer-events-none"></div>
    {{-- Central glow --}}
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[300px] bg-brand-neon/8 blur-[100px] rounded-full pointer-events-none"></div>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <div class="inline-flex items-center gap-2 px-3 py-1.5 border border-brand-neon/25 bg-brand-neon/8 text-brand-neon rounded-full mb-8">
            <span class="w-1.5 h-1.5 rounded-full bg-brand-neon animate-pulse"></span>
            <span class="text-3xs font-mono-gaming font-extrabold uppercase tracking-[0.2em]">Join the Community</span>
        </div>

        <h2 class="text-4xl sm:text-5xl font-black uppercase font-display text-white mb-6 leading-tight">
            Mulai Berbagi<br>
            <span class="bg-gradient-to-r from-brand-neon to-cyan-400 bg-clip-text text-transparent">Strategi Sekarang</span>
        </h2>

        <p class="text-slate-400 max-w-xl mx-auto mb-10 text-sm leading-relaxed">
            Bergabunglah dengan ribuan player Honor of Kings Indonesia. Catat build item andalanmu, bagikan ke komunitas, dan dapatkan feedback dari sesama pro player.
        </p>

        @guest
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('register') }}"
                   class="inline-flex items-center justify-center gap-2 bg-brand-neon hover:bg-brand-neon/90 text-brand-dark font-extrabold uppercase font-mono-gaming tracking-wider py-4 px-10 rounded-xl text-sm shadow-neon hover:shadow-neon-lg transition duration-300">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Register Gratis
                </a>
                <a href="{{ route('login') }}"
                   class="inline-flex items-center justify-center gap-2 bg-transparent border border-white/15 hover:border-white/30 text-slate-300 hover:text-white font-mono-gaming font-bold uppercase tracking-wider py-4 px-10 rounded-xl text-sm transition duration-300">
                    Login
                </a>
            </div>
        @else
            <a href="{{ route('builds.create') }}"
               class="inline-flex items-center justify-center gap-2 bg-brand-neon hover:bg-brand-neon/90 text-brand-dark font-extrabold uppercase font-mono-gaming tracking-wider py-4 px-12 rounded-xl text-sm shadow-neon hover:shadow-neon-lg transition duration-300">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Buat Build Baru
            </a>
        @endguest

        {{-- Trust indicators --}}
        <div class="flex flex-wrap items-center justify-center gap-6 mt-12 text-3xs font-mono-gaming text-slate-600 uppercase tracking-widest">
            <span class="flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-brand-neon" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                Gratis Selamanya
            </span>
            <span class="flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-brand-neon" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                Data Selalu Update
            </span>
            <span class="flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-brand-neon" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                Komunitas Indonesia
            </span>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    function toggleLike(buildId, button) {
        let isLiked = button.getAttribute('data-liked') === 'true';
        let url = `/ajax/builds/${buildId}/like`;

        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => {
            if (response.status === 401) {
                window.location.href = "{{ route('login') }}";
                return;
            }
            return response.json();
        })
        .then(data => {
            if (data) {
                button.setAttribute('data-liked', data.liked ? 'true' : 'false');
                let countSpan = button.querySelector('.likes-count');
                if (countSpan) countSpan.textContent = data.likes_count;
                let svg = button.querySelector('svg');
                if (svg) {
                    if (data.liked) {
                        svg.classList.add('text-red-500', 'fill-current');
                        svg.classList.remove('text-slate-500');
                    } else {
                        svg.classList.remove('text-red-500', 'fill-current');
                        svg.classList.add('text-slate-500');
                    }
                }
            }
        })
        .catch(err => console.error(err));
    }

    // Animate elements on scroll
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-fade-in-up');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.glass-panel, .glass-panel-neon').forEach(el => {
        el.style.opacity = '0';
        observer.observe(el);
    });
</script>
@endpush