@extends('layouts.app')

@section('title', 'Meta Tier List - HOK Build Guide')

@section('content')
<div class="bg-brand-dark min-h-screen py-10 relative">
    {{-- Ambient light background decoration --}}
    <div class="absolute top-0 left-0 w-96 h-96 bg-brand-neon/3 blur-[120px] rounded-full pointer-events-none"></div>
    <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-cyan-500/3 blur-[140px] rounded-full pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="mb-10">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-px h-6 bg-gradient-to-b from-brand-neon to-transparent"></div>
                <span class="text-3xs font-mono-gaming font-bold text-brand-neon uppercase tracking-[0.2em]">Meta Intelligence</span>
            </div>
            <h1 class="text-4xl font-extrabold text-white tracking-tight font-gaming">Meta Tier Lists</h1>
            <p class="text-slate-400 text-sm mt-2">Urutan kekuatan hero berdasarkan meta terkini.</p>
        </div>

        @forelse($tierlists as $tierlist)
            <a href="{{ route('tierlist.show', $tierlist->id) }}"
               class="block glass-panel hover:border-brand-neon/35 p-6 rounded-2xl mb-6 transition duration-300 group shadow-lg">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-5 gap-3">
                    <div>
                        <h2 class="text-xl font-extrabold text-white group-hover:text-brand-neon transition font-gaming uppercase tracking-wide">{{ $tierlist->title }}</h2>
                        <p class="text-3xs text-slate-500 font-mono-gaming uppercase tracking-wider mt-1">Patch {{ $tierlist->patch_version }} · by {{ $tierlist->creator->name ?? 'Admin' }}</p>
                    </div>
                    <span class="inline-flex items-center gap-1 text-3xs font-extrabold px-3.5 py-1.5 rounded-full bg-brand-neon/10 border border-brand-neon/25 text-brand-neon font-mono-gaming uppercase tracking-widest group-hover:bg-brand-neon group-hover:text-brand-dark transition duration-300 shrink-0">View Full &rarr;</span>
                </div>

                @php $tiers = $tierlist->tiers; @endphp
                <div class="space-y-2.5">
                    @foreach(['S','A','B','C','D'] as $tier)
                    <div class="flex items-center gap-4">
                        <x-tier-badge :tier="$tier" />
                        <div class="flex flex-wrap gap-2">
                             @forelse($tiers[$tier] ?? [] as $hero)
                                <div class="relative group/hero w-10 h-10 rounded-lg border border-white/5 bg-brand-dark overflow-hidden shadow">
                                    @if($hero->image)
                                        <img src="{{ $hero->image_url }}" alt="{{ $hero->name }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="text-3xs font-black text-slate-500 absolute inset-0 flex items-center justify-center">{{ substr($hero->name,0,1) }}</span>
                                    @endif
                                    <div class="absolute inset-0 bg-brand-dark/95 opacity-0 group-hover/hero:opacity-100 flex items-center justify-center transition duration-200">
                                        <span class="text-[0.45rem] font-mono-gaming font-extrabold text-brand-neon text-center px-0.5 leading-none uppercase truncate">{{ $hero->name }}</span>
                                    </div>
                                </div>
                            @empty
                                <span class="text-3xs text-slate-600 font-mono-gaming uppercase tracking-wider italic py-2">No heroes</span>
                            @endforelse
                        </div>
                    </div>
                    @endforeach
                </div>
            </a>
        @empty
            <div class="glass-panel p-20 rounded-2xl text-center">
                <p class="text-slate-500 font-mono-gaming">Belum ada tier list yang dipublikasikan.</p>
            </div>
        @endforelse

        <div class="mt-8">{{ $tierlists->links() }}</div>
    </div>
</div>
@endsection
