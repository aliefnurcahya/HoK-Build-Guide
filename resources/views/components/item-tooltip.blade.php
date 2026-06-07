@props(['item', 'size' => 'w-12 h-12'])

<div x-data="{ open: false }" class="relative inline-block" @mouseenter="open = true" @mouseleave="open = false">
    <!-- Item Icon -->
    <div class="{{ $size }} rounded-lg border border-slate-700 overflow-hidden bg-slate-800 hover:border-amber-500 cursor-pointer shrink-0">
        <img src="{{ $item->icon_url }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
    </div>

    <!-- Tooltip Box -->
    <div 
        x-show="open" 
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-2"
        class="absolute bottom-full left-1/2 -translate-x-1/2 mb-3 w-72 bg-slate-900 border border-slate-700/80 rounded-xl shadow-2xl p-4 z-50 pointer-events-none"
        style="display: none;"
    >
        <!-- Header -->
        <div class="flex justify-between items-start mb-2 border-b border-slate-800 pb-2">
            <div>
                <h4 class="font-extrabold text-sm text-slate-100 leading-tight">{{ $item->name }}</h4>
                <span class="text-3xs font-bold uppercase text-slate-500 tracking-wider">{{ $item->category }}</span>
            </div>
            <span class="text-xs font-black text-amber-400 select-none">
                {{ $item->gold_cost }}g
            </span>
        </div>

        <!-- Stats List -->
        @if($item->stats)
            <div class="space-y-1 mb-3">
                @foreach($item->stats as $statName => $val)
                    <div class="flex justify-between text-2xs">
                        <span class="text-slate-400 capitalize">{{ str_replace('_', ' ', $statName) }}</span>
                        <span class="font-bold text-amber-500">+{{ $val }}</span>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Passives / Actives -->
        <div class="space-y-2">
            @if($item->passive_name)
                <div class="bg-slate-950/40 p-2 rounded border border-slate-800/60">
                    <h5 class="text-3xs font-extrabold uppercase text-amber-400">Passive: {{ $item->passive_name }}</h5>
                    <p class="text-3xs text-slate-400 leading-normal mt-0.5">{{ $item->passive_description }}</p>
                </div>
            @endif
            @if($item->active_description)
                <div class="bg-cyan-950/20 p-2 rounded border border-cyan-800/20">
                    <h5 class="text-3xs font-extrabold uppercase text-cyan-400">Active Skill</h5>
                    <p class="text-3xs text-slate-400 leading-normal mt-0.5">{{ $item->active_description }}</p>
                </div>
            @endif
        </div>
        
        <!-- Arrow -->
        <div class="absolute top-full left-1/2 -translate-x-1/2 border-8 border-transparent border-t-slate-700/80"></div>
    </div>
</div>
