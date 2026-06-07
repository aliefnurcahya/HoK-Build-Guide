@props(['tier'])

@php
    $classes = match($tier) {
        'S' => 'bg-red-950 text-red-400 border-red-500/30',
        'A' => 'bg-amber-950 text-amber-400 border-amber-500/30',
        'B' => 'bg-cyan-950 text-cyan-400 border-cyan-500/30',
        'C' => 'bg-blue-950 text-blue-400 border-blue-500/30',
        'D' => 'bg-slate-800 text-slate-400 border-slate-700',
        default => 'bg-slate-900 text-slate-400 border-slate-800',
    };
@endphp

<span class="inline-flex items-center px-3 py-1 text-sm font-extrabold border rounded-md tracking-wider uppercase {{ $classes }}">
    {{ $tier }}
</span>
