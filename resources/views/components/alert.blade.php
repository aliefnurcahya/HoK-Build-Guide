@props(['type' => 'success'])

@php
    $classes = match($type) {
        'success' => 'bg-emerald-950/80 border-emerald-500/30 text-emerald-400',
        'error' => 'bg-rose-950/80 border-rose-500/30 text-rose-400',
        'warning' => 'bg-amber-950/80 border-amber-500/30 text-amber-400',
        default => 'bg-slate-900 border-slate-800 text-slate-300',
    };
@endphp

<div class="px-4 py-3 rounded-lg border flex justify-between items-center shadow-lg {{ $classes }}" role="alert">
    <div>
        {{ $slot }}
    </div>
</div>
