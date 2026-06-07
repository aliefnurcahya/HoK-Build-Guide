@extends('layouts.app')

@section('title', 'Patch Notes - HOK Build Guide')

@section('content')
<div class="bg-brand-dark min-h-screen py-10 relative">
    {{-- Ambient light background decoration --}}
    <div class="absolute top-0 left-0 w-96 h-96 bg-brand-neon/3 blur-[120px] rounded-full pointer-events-none"></div>
    <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-cyan-500/3 blur-[140px] rounded-full pointer-events-none"></div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="mb-10">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-px h-6 bg-gradient-to-b from-brand-neon to-transparent"></div>
                <span class="text-3xs font-mono-gaming font-bold text-brand-neon uppercase tracking-[0.2em]">Game Updates</span>
            </div>
            <h1 class="text-4xl font-extrabold text-white tracking-tight font-gaming">Patch Notes</h1>
            <p class="text-slate-400 text-sm mt-2">Semua perubahan balance dan update game terbaru.</p>
        </div>

        <div class="space-y-6">
            @forelse($patchNotes as $patch)
                <a href="{{ route('patch-notes.show', $patch->patch_version) }}"
                   class="block glass-panel hover:border-brand-neon/35 p-6 rounded-2xl transition duration-300 group shadow-lg">
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                        <div class="flex-grow">
                            <div class="flex items-center gap-3 mb-3">
                                <span class="text-3xs font-extrabold uppercase tracking-widest px-3 py-1 rounded-full border border-cyan-500/30 bg-cyan-500/10 text-cyan-400 font-mono-gaming">
                                    v{{ $patch->patch_version }}
                                </span>
                                <span class="text-3xs text-slate-500 font-mono-gaming uppercase tracking-wider">{{ $patch->released_at->format('d M Y') }}</span>
                            </div>
                            <h2 class="text-xl font-extrabold text-white group-hover:text-brand-neon transition font-gaming uppercase tracking-wide mb-2">{{ $patch->title }}</h2>
                            <p class="text-sm text-slate-400 line-clamp-2 leading-relaxed">{{ Str::limit(strip_tags($patch->content), 180) }}</p>
                        </div>
                        <div class="shrink-0 flex items-center pt-1">
                            <span class="text-3xs font-extrabold text-brand-neon group-hover:text-brand-neon/80 uppercase font-mono-gaming tracking-widest transition">Read More &rarr;</span>
                        </div>
                    </div>

                    @if($patch->patchNoteChanges->count())
                        <div class="flex flex-wrap gap-2 mt-5 pt-5 border-t border-white/5">
                            @foreach($patch->patchNoteChanges->take(6) as $change)
                                <span class="text-3xs px-2.5 py-0.5 rounded-lg font-bold font-mono-gaming tracking-wider uppercase
                                    @if($change->change_type === 'buff') bg-emerald-950/40 text-emerald-400 border border-emerald-700/30
                                    @elseif($change->change_type === 'nerf') bg-red-950/40 text-red-400 border border-red-700/30
                                    @elseif($change->change_type === 'rework') bg-purple-950/40 text-purple-400 border border-purple-700/30
                                    @else bg-slate-900 text-slate-500 border border-white/5 @endif font-mono-gaming">
                                    {{ $change->change_type }}
                                </span>
                            @endforeach
                            @if($patch->patchNoteChanges->count() > 6)
                                <span class="text-3xs px-2 py-0.5 rounded bg-slate-900 text-slate-500 font-mono-gaming font-bold">+{{ $patch->patchNoteChanges->count() - 6 }} more</span>
                            @endif
                        </div>
                    @endif
                </a>
            @empty
                <div class="glass-panel p-20 rounded-2xl text-center">
                    <p class="text-slate-500 font-mono-gaming">Belum ada patch notes tersedia.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-8">{{ $patchNotes->links() }}</div>
    </div>
</div>
@endsection
