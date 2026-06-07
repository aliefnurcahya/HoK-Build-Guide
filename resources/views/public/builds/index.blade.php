@extends('layouts.app')

@section('title', 'Community Builds - HOK Build Guide')

@section('content')
<div class="py-10 bg-brand-dark min-h-screen relative">
    {{-- Ambient light background decoration --}}
    <div class="absolute top-0 left-0 w-96 h-96 bg-brand-neon/3 blur-[120px] rounded-full pointer-events-none"></div>
    <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-cyan-500/3 blur-[140px] rounded-full pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="mb-10">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-px h-6 bg-gradient-to-b from-brand-neon to-transparent"></div>
                <span class="text-3xs font-mono-gaming font-bold text-brand-neon uppercase tracking-[0.2em]">Strategy Library</span>
            </div>
            <h1 class="text-4xl font-extrabold text-white tracking-tight font-gaming">Community Builds</h1>
            <p class="text-slate-400 text-sm mt-2">Browse, filter and discover the best build guides for every hero.</p>
        </div>

        <!-- Filters -->
        <div class="glass-panel p-6 rounded-2xl mb-8">
            <form method="GET" class="flex flex-col md:flex-row gap-4 ajax-search-form" data-target="#search-results">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Search build title..."
                    class="flex-grow px-4 py-2.5 rounded-xl text-sm glass-input placeholder-slate-600 transition">

                <select name="hero_id" class="px-4 py-2.5 rounded-xl text-sm glass-input transition">
                    <option value="">All Heroes</option>
                    @foreach($heroes as $hero)
                        <option value="{{ $hero->id }}" @selected(request('hero_id') == $hero->id)>{{ $hero->name }}</option>
                    @endforeach
                </select>

                <select name="playstyle" class="px-4 py-2.5 rounded-xl text-sm glass-input transition">
                    <option value="">All Playstyles</option>
                    @foreach(['Early','Mid','Late','AllAround'] as $ps)
                        <option value="{{ $ps }}" @selected(request('playstyle') === $ps)>{{ $ps }}</option>
                    @endforeach
                </select>

                <select name="sort" class="px-4 py-2.5 rounded-xl text-sm glass-input transition">
                    <option value="latest" @selected(request('sort','latest')==='latest')>Latest</option>
                    <option value="popular" @selected(request('sort')==='popular')>Most Liked</option>
                    <option value="views" @selected(request('sort')==='views')>Most Viewed</option>
                </select>

                <button type="submit" class="px-6 py-2.5 bg-brand-neon hover:bg-brand-neon/90 text-brand-dark font-extrabold uppercase font-mono-gaming tracking-wider rounded-xl text-xs transition duration-300 whitespace-nowrap">
                    Apply Filters
                </button>
            </form>
        </div>

        <!-- Build Grid -->
        <div id="search-results">
            @if($builds->count())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8">
                    @foreach($builds as $build)
                        <x-build-card :build="$build" />
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="flex justify-center">
                    {{ $builds->withQueryString()->links() }}
                </div>
            @else
                <div class="glass-panel p-20 rounded-2xl text-center">
                    <svg class="mx-auto h-12 w-12 text-slate-600 mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <h3 class="text-slate-400 font-bold font-gaming">No builds found</h3>
                    <p class="text-slate-500 text-sm mt-1">Try adjusting your filters.</p>
                </div>
            @endif
        </div>
    </div>
</div>
</div>
</div>
@endsection

@push('scripts')
<script>
function toggleLike(buildId, button) {
    fetch(`/ajax/builds/${buildId}/like`, {
        method: 'POST',
        headers: {'Content-Type':'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content}
    }).then(r => { if(r.status===401){window.location.href='/login';return;} return r.json(); })
    .then(data => {
        if(!data) return;
        button.setAttribute('data-liked', data.liked ? 'true' : 'false');
        button.querySelector('.likes-count').textContent = data.likes_count;
        const svg = button.querySelector('svg');
        if(data.liked){ svg.classList.add('text-red-500','fill-current'); svg.classList.remove('text-slate-500'); }
        else { svg.classList.remove('text-red-500','fill-current'); svg.classList.add('text-slate-500'); }
    });
}
</script>
@endpush
