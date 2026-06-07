@extends('layouts.app')

@section('title', $tierlist->title . ' - HOK Build Guide')

@section('content')
<div class="bg-brand-dark min-h-screen py-10 relative">
    {{-- Ambient light background decoration --}}
    <div class="absolute top-0 left-0 w-96 h-96 bg-brand-neon/3 blur-[120px] rounded-full pointer-events-none"></div>
    <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-cyan-500/3 blur-[140px] rounded-full pointer-events-none"></div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <!-- Header -->
        <div class="glass-panel-neon p-8 rounded-2xl mb-10 relative overflow-hidden shadow-xl">
            <div class="absolute -top-16 -right-16 w-48 h-48 bg-brand-neon/5 rounded-full blur-3xl pointer-events-none"></div>
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6 relative z-10">
                <div>
                    <div class="flex items-center gap-3 mb-3">
                        <span class="text-3xs font-extrabold uppercase tracking-widest px-3 py-1 rounded-full border border-brand-neon/30 bg-brand-neon/10 text-brand-neon font-mono-gaming">Patch {{ $tierlist->patch_version }}</span>
                        <span class="text-3xs text-slate-500 font-mono-gaming uppercase tracking-wider">Updated {{ $tierlist->updated_at->diffForHumans() }}</span>
                    </div>
                    <h1 class="text-3xl font-black text-white mb-2 font-gaming uppercase tracking-wide">{{ $tierlist->title }}</h1>
                    @if($tierlist->description)
                        <p class="text-slate-400 text-sm max-w-2xl leading-relaxed">{{ $tierlist->description }}</p>
                    @endif
                    <p class="text-3xs text-slate-500 font-mono-gaming uppercase tracking-wider mt-3">by {{ $tierlist->creator->name ?? 'Admin' }}</p>
                </div>
                <a href="{{ route('tierlist.index') }}" class="shrink-0 text-xs font-extrabold text-slate-400 hover:text-brand-neon font-mono-gaming uppercase tracking-wider transition duration-200">&larr; All Tier Lists</a>
            </div>
        </div>

        <!-- Tier List -->
        @php
            $tierColors = [
                'S' => ['bg'=>'bg-red-950/20',     'border'=>'border-red-700/20',     'text'=>'text-red-400',     'label'=>'bg-gradient-to-r from-red-600 to-rose-500'],
                'A' => ['bg'=>'bg-purple-950/20',  'border'=>'border-purple-700/20',  'text'=>'text-purple-400',  'label'=>'bg-gradient-to-r from-purple-600 to-indigo-500'],
                'B' => ['bg'=>'bg-cyan-950/20',    'border'=>'border-cyan-700/20',    'text'=>'text-cyan-400',    'label'=>'bg-gradient-to-r from-blue-600 to-cyan-500'],
                'C' => ['bg'=>'bg-emerald-950/20', 'border'=>'border-emerald-700/20', 'text'=>'text-emerald-400', 'label'=>'bg-gradient-to-r from-emerald-600 to-teal-500'],
                'D' => ['bg'=>'bg-slate-900/30',   'border'=>'border-slate-700/20',   'text'=>'text-slate-400',   'label'=>'bg-gradient-to-r from-slate-600 to-slate-700'],
            ];
            $tiers = $tierlist->tiers;
        @endphp

        <div class="space-y-4">
            @foreach(['S','A','B','C','D'] as $tier)
            @php $c = $tierColors[$tier]; @endphp
            <div class="flex gap-0 rounded-2xl border {{ $c['border'] }} {{ $c['bg'] }} overflow-hidden shadow-lg">
                <!-- Tier Label -->
                <div class="{{ $c['label'] }} flex items-center justify-center w-16 shrink-0">
                    <span class="text-3xl font-black text-white drop-shadow-md font-mono-gaming">{{ $tier }}</span>
                </div>

                <!-- Heroes -->
                <div class="flex-grow p-5">
                    <div class="flex flex-wrap gap-4">
                        @forelse($tiers[$tier] ?? [] as $hero)
                            <a href="{{ route('heroes.show', $hero->slug) }}" class="group flex flex-col items-center gap-1.5 w-16 text-center">
                                <div class="w-14 h-14 rounded-xl border border-white/5 bg-brand-dark overflow-hidden group-hover:border-brand-neon/50 transition duration-300 shadow-md">
                                    @if($hero->image)
                                        <img src="{{ $hero->image_url }}" alt="{{ $hero->name }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-xl font-black text-slate-700 bg-slate-900">{{ substr($hero->name,0,1) }}</div>
                                    @endif
                                </div>
                                <span class="text-4xs font-mono-gaming font-bold text-slate-400 group-hover:text-brand-neon transition leading-none truncate w-full uppercase">{{ $hero->name }}</span>
                            </a>
                        @empty
                            <span class="text-3xs text-slate-600 font-mono-gaming uppercase tracking-wider italic py-3">No heroes in this tier</span>
                        @endforelse
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Legend -->
        <div class="mt-10 glass-panel p-6 rounded-2xl">
            <h2 class="text-xs font-extrabold uppercase tracking-widest text-brand-neon font-mono-gaming mb-4">≫ Tier Legend</h2>
            <div class="grid grid-cols-1 sm:grid-cols-5 gap-4">
                @foreach(['S' => 'God Tier — Extremely overpowered', 'A' => 'Strong — Reliable picks', 'B' => 'Good — Situationally strong', 'C' => 'Average — Not optimal', 'D' => 'Weak — Avoid in ranked'] as $t => $desc)
                    <div class="flex items-start gap-2.5">
                        <x-tier-badge :tier="$t" />
                        <span class="text-2xs text-slate-400 leading-tight font-mono-gaming uppercase mt-0.5">{{ $desc }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
    </div>
</div>
@endsection
