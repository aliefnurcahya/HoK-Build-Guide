@extends('layouts.app')

@section('title', $hero->name . ' - HOK Build Guide')

@section('content')
<div class="bg-brand-dark/20 min-h-screen relative z-10">

    <!-- Hero Banner -->
    <div class="relative bg-gradient-to-b from-brand-dark to-brand-dark/95 border-b border-white/5 overflow-hidden z-10">
        <div class="absolute inset-0 z-0">
            <img src="{{ $hero->image_url }}" alt="{{ $hero->name }}" class="w-full h-full object-cover opacity-15 scale-110 blur-sm">
            <div class="absolute inset-0 bg-gradient-to-r from-brand-dark via-brand-dark/90 to-transparent"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-brand-dark via-transparent to-transparent"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 z-10">
            <div class="flex flex-col md:flex-row items-start md:items-center gap-8">
                <!-- Hero Portrait -->
                <div class="w-32 h-32 md:w-40 md:h-40 rounded-2xl overflow-hidden border-2 border-brand-neon/30 hover:border-brand-neon/60 shadow-2xl shadow-brand-neon/5 shrink-0 bg-brand-dark transition duration-300">
                    <img src="{{ $hero->image_url }}" alt="{{ $hero->name }}" class="w-full h-full object-cover">
                </div>

                <!-- Hero Info -->
                <div class="flex-grow">
                    <div class="flex flex-wrap items-center gap-3 mb-3">
                        <span class="text-3xs font-mono-gaming font-extrabold uppercase tracking-widest px-3 py-1 rounded border border-white/10 bg-brand-dark text-slate-400">{{ $hero->role }}</span>
                        <span class="text-3xs font-mono-gaming font-extrabold uppercase tracking-widest px-3 py-1 rounded border
                            @if($hero->difficulty === 'Easy') border-emerald-500/30 bg-emerald-950/20 text-emerald-400
                            @elseif($hero->difficulty === 'Medium') border-brand-neon/30 bg-brand-neon/10 text-brand-neon
                            @else border-rose-500/30 bg-rose-950/20 text-rose-400 @endif">
                            {{ $hero->difficulty }}
                        </span>
                    </div>
                    <h1 class="text-4xl md:text-5xl font-extrabold text-slate-100 mb-2 font-display uppercase tracking-wide">{{ $hero->name }}</h1>
                    <p class="text-slate-400 text-sm font-mono-gaming uppercase tracking-widest">{{ $hero->specialty }}</p>

                    @if($hero->lore)
                        <p class="text-slate-400 text-xs mt-4 max-w-2xl leading-relaxed italic border-l-2 border-brand-neon/30 pl-4 font-sans">{{ Str::limit($hero->lore, 200) }}</p>
                    @endif
                </div>

                <!-- Quick Stats -->
                <div class="glass-panel p-5 rounded-xl space-y-3 min-w-[200px] bg-brand-dark/40 border border-white/5 shadow-xl">
                    <h3 class="text-3xs font-mono-gaming font-extrabold uppercase tracking-widest text-brand-neon mb-4">Base Stats</h3>
                    @foreach([
                        'HP' => $hero->base_hp,
                        'Mana' => $hero->base_mana,
                        'Attack' => $hero->base_attack,
                        'Defense' => $hero->base_defense,
                        'Mag. Def' => $hero->base_magic_defense,
                        'Atk Speed' => $hero->base_attack_speed,
                        'Move Spd' => $hero->base_move_speed,
                    ] as $label => $value)
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-slate-500 font-mono-gaming tracking-wide text-3xs">{{ $label }}</span>
                            <span class="font-bold text-slate-300 font-mono-gaming text-2xs">{{ $value }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- Main Content: Builds -->
            <div class="lg:col-span-2 space-y-8">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-100 mb-6 font-gaming uppercase tracking-wider">Community Builds for {{ $hero->name }}</h2>

                    @if($hero->builds->count())
                        <div class="space-y-4">
                            @foreach($hero->builds as $build)
                            <a href="{{ route('builds.show', $build->slug) }}" class="block glass-panel hover:border-brand-neon/30 hover:shadow-brand-neon/5 p-5 rounded-xl transition duration-300 group bg-brand-dark/30">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="flex-grow">
                                        <h3 class="font-bold text-slate-200 group-hover:text-brand-neon transition mb-1 font-gaming text-base">{{ $build->title }}</h3>
                                        <p class="text-xs text-slate-400 line-clamp-2">{{ $build->description }}</p>
                                        <div class="flex items-center gap-4 mt-3 text-3xs text-slate-500 font-mono-gaming uppercase tracking-wider">
                                            <span>{{ ucfirst($build->playstyle) }} Focus</span>
                                            <span>•</span>
                                            <span>{{ $build->difficulty }}</span>
                                            <span>•</span>
                                            <span>by {{ $build->user->name }}</span>
                                        </div>
                                    </div>
                                    <div class="text-right shrink-0 font-mono-gaming">
                                        <div class="text-xs text-red-400">❤ {{ $build->likes_count }}</div>
                                        <div class="text-3xs text-slate-500 mt-1">{{ $build->views_count }} views</div>
                                    </div>
                                </div>
                            </a>
                            @endforeach
                        </div>
                    @else
                        <div class="glass-panel p-12 rounded-xl text-center border border-white/5 bg-brand-dark/20">
                            <p class="text-slate-400 text-sm font-mono-gaming">Belum ada build tersedia untuk hero ini.</p>
                            @auth
                                <a href="{{ route('builds.create') }}" class="mt-4 inline-block px-6 py-2.5 bg-brand-neon hover:bg-brand-neon/90 text-brand-dark font-extrabold uppercase font-mono-gaming tracking-wider rounded-lg text-xs transition">
                                    Buat Build Pertama
                                </a>
                            @endauth
                        </div>
                    @endif
                </div>
            </div>

            <!-- Sidebar: Community Vote -->
            <div class="space-y-6">

                <!-- Community Tier Vote -->
                <div class="glass-panel-neon p-6 rounded-xl bg-brand-dark/40 shadow-xl" id="community-vote-panel" x-data="{
                    votes: {{ json_encode($hero->community_tier_votes) }},
                    userVote: null,
                    totalVotes: {{ array_sum($hero->community_tier_votes) }},
                    async castVote(tier) {
                        const res = await fetch('/ajax/heroes/{{ $hero->id }}/vote', {
                            method: 'POST',
                            headers: {'Content-Type':'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content},
                            body: JSON.stringify({tier})
                        });
                        if (res.status === 401) { window.location.href='/login'; return; }
                        const data = await res.json();
                        this.votes = data.votes;
                        this.userVote = data.user_vote;
                        this.totalVotes = Object.values(data.votes).reduce((a,b)=>a+b,0);
                    },
                    getPercent(tier) {
                        if (!this.totalVotes) return 0;
                        return Math.round(((this.votes[tier] || 0) / this.totalVotes) * 100);
                    }
                }">
                    <h3 class="text-xs font-mono-gaming font-extrabold text-brand-neon uppercase tracking-widest mb-2">Community Tier Vote</h3>
                    <p class="text-3xs text-slate-400 mb-5 font-mono-gaming">Menurut komunitas, tier berapa hero ini di meta saat ini?</p>

                    @php $tierColors = ['S' => 'red', 'A' => 'amber', 'B' => 'cyan', 'C' => 'blue', 'D' => 'slate']; @endphp
                    <div class="space-y-3.5 mb-6">
                        @foreach(['S','A','B','C','D'] as $tier)
                        <div class="flex items-center gap-3">
                            <span class="w-8 text-center font-extrabold text-sm font-mono-gaming
                                @if($tier==='S') text-red-400
                                @elseif($tier==='A') text-amber-400
                                @elseif($tier==='B') text-cyan-400
                                @elseif($tier==='C') text-blue-400
                                @else text-slate-400 @endif">{{ $tier }}</span>
                            <div class="flex-grow bg-brand-dark/80 rounded-full h-1.5 overflow-hidden">
                                <div class="h-full rounded-full transition-all duration-500
                                    @if($tier==='S') bg-red-500
                                    @elseif($tier==='A') bg-amber-500
                                    @elseif($tier==='B') bg-cyan-500
                                    @elseif($tier==='C') bg-blue-500
                                    @else bg-slate-600 @endif"
                                    :style="`width: ${getPercent('{{ $tier }}')}%`"
                                ></div>
                            </div>
                            <span class="text-3xs font-mono-gaming font-bold text-slate-400 w-8 text-right" x-text="`${getPercent('{{ $tier }}')}%`"></span>
                        </div>
                        @endforeach
                    </div>

                    <p class="text-3xs text-slate-500 mb-4 text-center font-mono-gaming" x-text="`${totalVotes} votes`"></p>

                    @auth
                    <div class="grid grid-cols-5 gap-2">
                        @foreach(['S','A','B','C','D'] as $tier)
                        <button
                            @click="castVote('{{ $tier }}')"
                            :class="userVote === '{{ $tier }}' ? 'ring-2 ring-brand-neon border-brand-neon' : ''"
                            class="py-2 rounded-lg border border-white/5 bg-brand-dark/60 hover:border-brand-neon text-xs font-mono-gaming font-extrabold transition uppercase tracking-wider
                                @if($tier==='S') text-red-400
                                @elseif($tier==='A') text-amber-400
                                @elseif($tier==='B') text-cyan-400
                                @elseif($tier==='C') text-blue-400
                                @else text-slate-400 @endif">
                            {{ $tier }}
                        </button>
                        @endforeach
                    </div>
                    @else
                    <a href="{{ route('login') }}" class="block text-center text-xs font-mono-gaming font-semibold text-brand-neon hover:text-brand-neon/80 uppercase tracking-wider">Login to vote &rarr;</a>
                    @endauth
                </div>

                <!-- Quick Links -->
                <div class="glass-panel p-6 rounded-xl bg-brand-dark/40">
                    <h3 class="text-xs font-mono-gaming font-extrabold text-slate-300 uppercase tracking-widest mb-4">Quick Links</h3>
                    <div class="space-y-2 font-mono-gaming text-3xs tracking-wider uppercase">
                        <a href="{{ route('builds.index') }}?hero_id={{ $hero->id }}" class="flex items-center justify-between text-slate-400 hover:text-brand-neon transition py-1 font-semibold">
                            All {{ $hero->name }} Builds <span>&rarr;</span>
                        </a>
                        <a href="{{ route('tierlist.index') }}" class="flex items-center justify-between text-slate-400 hover:text-brand-neon transition py-1 font-semibold">
                            Meta Tier List <span>&rarr;</span>
                        </a>
                        @auth
                        <a href="{{ route('builds.create') }}" class="flex items-center justify-between text-brand-neon hover:text-brand-neon/80 transition py-1 font-bold">
                            + Create Build for {{ $hero->name }} <span>&rarr;</span>
                        </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
