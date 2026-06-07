@extends('layouts.app')

@section('title', $patchNote->title . ' - HOK Build Guide')

@section('content')
<div class="bg-brand-dark min-h-screen py-10 relative">
    {{-- Ambient light background decoration --}}
    <div class="absolute top-0 left-0 w-96 h-96 bg-brand-neon/3 blur-[120px] rounded-full pointer-events-none"></div>
    <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-cyan-500/3 blur-[140px] rounded-full pointer-events-none"></div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <!-- Header -->
        <div class="glass-panel-neon p-8 rounded-2xl mb-8 relative overflow-hidden shadow-xl">
            <div class="absolute -top-16 -right-16 w-48 h-48 bg-brand-neon/5 rounded-full blur-3xl pointer-events-none"></div>
            <div class="flex items-center gap-3 mb-4 relative z-10">
                <span class="text-3xs font-extrabold uppercase tracking-widest px-3 py-1 rounded-full border border-cyan-500/30 bg-cyan-500/10 text-cyan-400 font-mono-gaming">v{{ $patchNote->patch_version }}</span>
                <span class="text-3xs text-slate-500 font-mono-gaming uppercase tracking-wider">{{ $patchNote->released_at->format('d F Y') }}</span>
            </div>
            <h1 class="text-3xl font-black text-white mb-2 font-gaming uppercase tracking-wide relative z-10">{{ $patchNote->title }}</h1>
            <p class="text-3xs text-slate-500 font-mono-gaming uppercase tracking-wider relative z-10">by {{ $patchNote->creator->name ?? 'Admin' }}</p>
        </div>

        <!-- Individual Changes grouped by Hero / Item -->
        @if($patchNote->patchNoteChanges->count())
        @php
            $changeColors = [
                'buff'   => ['badge' => 'bg-emerald-500/15 border-emerald-500/30 text-emerald-400', 'dot' => 'bg-emerald-400', 'icon' => '▲'],
                'nerf'   => ['badge' => 'bg-red-500/15 border-red-500/30 text-red-400',             'dot' => 'bg-red-400',     'icon' => '▼'],
                'rework' => ['badge' => 'bg-purple-500/15 border-purple-500/30 text-purple-400',    'dot' => 'bg-purple-400',  'icon' => '↺'],
                'new'    => ['badge' => 'bg-blue-500/15 border-blue-500/30 text-blue-400',          'dot' => 'bg-blue-400',    'icon' => '★'],
                'other'  => ['badge' => 'bg-slate-800/50 border-slate-700/40 text-slate-400',       'dot' => 'bg-slate-500',   'icon' => '•'],
            ];

            // Group by changeable entity (hero or item) to show one card per entity
            $byEntity = $patchNote->patchNoteChanges->groupBy(fn($c) => $c->changeable_type . '_' . $c->changeable_id);
        @endphp

        <div class="glass-panel p-6 rounded-2xl mb-8">
            <h2 class="text-xs font-extrabold uppercase tracking-widest text-brand-neon font-mono-gaming mb-5">≫ Individual Changes</h2>

            {{-- Hero Changes --}}
            @if($heroChanges->count())
            <div class="mb-6">
                <h3 class="text-3xs font-extrabold uppercase tracking-widest text-slate-500 font-mono-gaming mb-3 flex items-center gap-2">
                    <span class="w-4 h-px bg-slate-700 block"></span>
                    Hero Changes
                    <span class="text-3xs px-2 py-0.5 rounded-full bg-slate-800 text-slate-400">{{ $heroChanges->count() }}</span>
                </h3>
                <div class="space-y-3">
                    @foreach($heroChanges->groupBy('changeable_id') as $heroId => $heroEntryChanges)
                    @php $heroName = $heroEntryChanges->first()->changeable->name ?? 'Unknown Hero'; @endphp
                    <div class="rounded-xl border border-slate-800/60 bg-slate-900/40 overflow-hidden">
                        <!-- Hero Name Header -->
                        <div class="flex items-center gap-3 px-4 py-3 bg-slate-900/60 border-b border-slate-800/40">
                            <div class="w-8 h-8 rounded-lg bg-brand-neon/10 border border-brand-neon/20 flex items-center justify-center shrink-0">
                                <span class="text-brand-neon font-black text-xs font-mono-gaming">{{ strtoupper(substr($heroName, 0, 1)) }}</span>
                            </div>
                            <div>
                                <p class="text-sm font-extrabold text-slate-100 leading-none">{{ $heroName }}</p>
                                <p class="text-3xs text-slate-500 font-mono-gaming uppercase tracking-wider mt-0.5">Hero</p>
                            </div>
                            <div class="ml-auto flex gap-1.5">
                                @foreach($heroEntryChanges->pluck('change_type')->unique() as $ctype)
                                @php $col = $changeColors[$ctype] ?? $changeColors['other']; @endphp
                                <span class="text-3xs font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-full border {{ $col['badge'] }} font-mono-gaming">{{ $ctype }}</span>
                                @endforeach
                            </div>
                        </div>
                        <!-- Changes List -->
                        <div class="divide-y divide-slate-800/30">
                            @foreach($heroEntryChanges as $change)
                            @php $col = $changeColors[$change->change_type] ?? $changeColors['other']; @endphp
                            <div class="flex items-start gap-3 px-4 py-3">
                                <span class="text-base {{ str_replace('text-', 'text-', $col['badge']) }} mt-0.5 shrink-0 font-bold leading-none">{{ $col['icon'] }}</span>
                                <p class="text-xs text-slate-300 leading-relaxed">{{ $change->description }}</p>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Item Changes --}}
            @if($itemChanges->count())
            <div>
                <h3 class="text-3xs font-extrabold uppercase tracking-widest text-slate-500 font-mono-gaming mb-3 flex items-center gap-2">
                    <span class="w-4 h-px bg-slate-700 block"></span>
                    Item Changes
                    <span class="text-3xs px-2 py-0.5 rounded-full bg-slate-800 text-slate-400">{{ $itemChanges->count() }}</span>
                </h3>
                <div class="space-y-3">
                    @foreach($itemChanges->groupBy('changeable_id') as $itemId => $itemEntryChanges)
                    @php $itemName = $itemEntryChanges->first()->changeable->name ?? 'Unknown Item'; @endphp
                    <div class="rounded-xl border border-slate-800/60 bg-slate-900/40 overflow-hidden">
                        <!-- Item Name Header -->
                        <div class="flex items-center gap-3 px-4 py-3 bg-slate-900/60 border-b border-slate-800/40">
                            <div class="w-8 h-8 rounded-lg bg-amber-500/10 border border-amber-500/20 flex items-center justify-center shrink-0">
                                <span class="text-amber-400 font-black text-xs font-mono-gaming">{{ strtoupper(substr($itemName, 0, 1)) }}</span>
                            </div>
                            <div>
                                <p class="text-sm font-extrabold text-slate-100 leading-none">{{ $itemName }}</p>
                                <p class="text-3xs text-slate-500 font-mono-gaming uppercase tracking-wider mt-0.5">Item</p>
                            </div>
                            <div class="ml-auto flex gap-1.5">
                                @foreach($itemEntryChanges->pluck('change_type')->unique() as $ctype)
                                @php $col = $changeColors[$ctype] ?? $changeColors['other']; @endphp
                                <span class="text-3xs font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-full border {{ $col['badge'] }} font-mono-gaming">{{ $ctype }}</span>
                                @endforeach
                            </div>
                        </div>
                        <!-- Changes List -->
                        <div class="divide-y divide-slate-800/30">
                            @foreach($itemEntryChanges as $change)
                            @php $col = $changeColors[$change->change_type] ?? $changeColors['other']; @endphp
                            <div class="flex items-start gap-3 px-4 py-3">
                                <span class="text-base {{ str_replace('text-', 'text-', $col['badge']) }} mt-0.5 shrink-0 font-bold leading-none">{{ $col['icon'] }}</span>
                                <p class="text-xs text-slate-300 leading-relaxed">{{ $change->description }}</p>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

        </div>
        @endif

        <!-- Full Patch Notes Content -->
        @if($patchNote->content)
        <div class="glass-panel p-8 rounded-2xl prose prose-invert prose-sm max-w-none shadow-lg
            prose-headings:text-white prose-headings:font-extrabold prose-headings:font-gaming prose-headings:uppercase
            prose-p:text-slate-300 prose-p:leading-relaxed
            prose-li:text-slate-300
            prose-strong:text-brand-neon prose-strong:font-bold
            prose-a:text-cyan-400 hover:prose-a:text-cyan-300">
            <h2 class="text-xs font-extrabold uppercase tracking-widest text-brand-neon font-mono-gaming mb-5 not-prose">≫ Patch Notes Overview</h2>
            {!! nl2br(e($patchNote->content)) !!}
        </div>
        @endif

        <!-- Navigation -->
        <div class="flex justify-between mt-8">
            <a href="{{ route('patch-notes.index') }}" class="text-xs font-extrabold text-slate-400 hover:text-brand-neon font-mono-gaming uppercase tracking-wider transition duration-200">&larr; All Patch Notes</a>
        </div>
    </div>
</div>
@endsection
