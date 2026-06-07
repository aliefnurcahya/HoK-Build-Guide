@props(['build'])

<div class="glass-panel hover:border-brand-neon/30 glow-neon-hover rounded-xl overflow-hidden flex flex-col h-full group transition duration-300 bg-brand-dark/40">
    <div class="p-5 flex-grow flex flex-col">
        <!-- Hero and Playstyle -->
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-full border border-white/10 overflow-hidden bg-brand-dark shrink-0">
                    <img src="{{ $build->hero->image_url }}" alt="{{ $build->hero->name }}" class="w-full h-full object-cover">
                </div>
                <div>
                    <h4 class="font-bold text-slate-100 group-hover:text-brand-neon transition leading-tight text-sm">{{ $build->hero->name }}</h4>
                    <span class="text-3xs text-slate-400 font-mono-gaming uppercase tracking-wider">{{ $build->playstyle }} Playstyle</span>
                </div>
            </div>
            
            <span class="text-4xs font-mono-gaming font-extrabold uppercase px-2 py-0.5 rounded border border-white/5 bg-brand-dark text-slate-400 tracking-wider">
                {{ $build->difficulty }}
            </span>
        </div>

        <!-- Title and Description -->
        <a href="{{ route('builds.show', $build->slug) }}" class="block flex-grow">
            <h3 class="font-bold text-base text-slate-200 mb-2 leading-snug line-clamp-2 group-hover:text-brand-neon transition font-gaming">
                {{ $build->title }}
            </h3>
            <p class="text-xs text-slate-400 line-clamp-3 mb-4 leading-relaxed font-sans">
                {{ $build->description }}
            </p>
        </a>

        <!-- Interactions -->
        <div class="flex items-center justify-between text-xs text-slate-400 pt-4 border-t border-white/5 mt-auto">
            <!-- Like button (AJAX or static) -->
            <div class="flex items-center space-x-4 font-mono-gaming text-3xs">
                @auth
                    <button 
                        onclick="event.preventDefault(); toggleLike({{ $build->id }}, this)" 
                        class="flex items-center space-x-1.5 hover:text-red-400 transition group/like"
                        data-liked="{{ $build->liked_by_current_user ? 'true' : 'false' }}"
                    >
                        <svg class="w-3.5 h-3.5 {{ $build->liked_by_current_user ? 'text-red-500 fill-current' : 'text-slate-500 group-hover/like:text-red-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                        <span class="likes-count font-bold">{{ $build->likes_count }}</span>
                    </button>
                @else
                    <div class="flex items-center space-x-1.5 text-slate-500">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                        <span class="font-bold">{{ $build->likes_count }}</span>
                    </div>
                @endauth

                <div class="flex items-center space-x-1.5 text-slate-500">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    <span class="font-bold">{{ $build->views_count }}</span>
                </div>
            </div>

            <!-- Author info -->
            <div class="flex items-center space-x-2 shrink-0 font-mono-gaming text-3xs">
                <img src="{{ $build->user->avatar_url }}" alt="{{ $build->user->name }}" class="w-5 h-5 rounded-full object-cover border border-white/10">
                <span class="font-bold text-slate-400 truncate max-w-[80px]">{{ $build->user->username }}</span>
            </div>
        </div>
    </div>
</div>
