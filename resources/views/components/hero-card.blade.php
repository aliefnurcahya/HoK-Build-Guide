@props(['hero'])

<div class="glass-panel hover:border-brand-neon/40 glow-neon-hover rounded-xl overflow-hidden group transition duration-300 flex flex-col">
    <a href="{{ route('heroes.show', $hero->slug) }}" class="flex flex-col h-full">
        <div class="aspect-[3/4] bg-brand-dark relative overflow-hidden">
            <img src="{{ $hero->image_url }}" alt="{{ $hero->name }}" class="w-full h-full object-cover group-hover:scale-110 filter group-hover:brightness-110 transition duration-700 ease-out">
            
            <!-- Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-t from-brand-dark via-brand-dark/20 to-transparent opacity-90 group-hover:opacity-80 transition duration-300"></div>
            
            <!-- Difficulty Badge -->
            <span class="absolute top-3 right-3 text-3xs font-mono-gaming font-extrabold uppercase px-2 py-0.5 rounded border border-white/10 bg-brand-dark/95 text-slate-300 tracking-wider">
                {{ $hero->difficulty }}
            </span>
            
            <!-- Role Badge bottom left inside image -->
            <span class="absolute bottom-3 left-3 text-4xs font-mono-gaming font-extrabold uppercase px-2 py-0.5 rounded border border-brand-neon/20 bg-brand-neon/10 text-brand-neon tracking-widest">
                {{ $hero->role }}
            </span>
        </div>
        <div class="p-4 flex-grow flex flex-col justify-between bg-brand-dark/40 border-t border-white/5">
            <h3 class="font-bold text-base text-slate-100 group-hover:text-brand-neon transition tracking-wide">{{ $hero->name }}</h3>
            <div class="flex items-center justify-between mt-1 text-3xs text-slate-500 font-mono-gaming">
                <span>SPECIALTY</span>
                <span class="text-slate-400 font-bold truncate max-w-[120px] uppercase tracking-wider">{{ $hero->specialty }}</span>
            </div>
        </div>
    </a>
</div>