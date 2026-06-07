@extends('layouts.app')

@section('title', 'Heroes - HOK Build Guide Platform')

@section('content')
<div class="min-h-screen bg-brand-dark relative z-10" x-data="{
    query: '',
    selectedRole: '',
    heroes: [],
    loading: false,
    loadingMore: false,
    currentPage: 1,
    lastPage: 1,
    total: 0,
    hasMore: false,
    perPage: 24,

    init() {
        this.fetchHeroes(true);
    },

    fetchHeroes(reset = false) {
        if (reset) {
            this.currentPage = 1;
            this.heroes = [];
        }
        this.loading = true;
        let url = `/ajax/heroes/search?q=${encodeURIComponent(this.query)}&role=${encodeURIComponent(this.selectedRole)}&page=${this.currentPage}&per_page=${this.perPage}`;
        fetch(url)
            .then(res => res.json())
            .then(data => {
                const newHeroes = data.data || [];
                if (reset) {
                    this.heroes = newHeroes;
                } else {
                    this.heroes = [...this.heroes, ...newHeroes];
                }
                const meta = data.meta || {};
                this.lastPage  = meta.last_page  || 1;
                this.total     = meta.total      || newHeroes.length;
                this.hasMore   = meta.has_more   || false;
                this.loading   = false;
                this.loadingMore = false;
            })
            .catch(err => {
                console.error(err);
                this.loading = false;
                this.loadingMore = false;
            });
    },

    loadMore() {
        if (!this.hasMore || this.loadingMore) return;
        this.loadingMore = true;
        this.currentPage++;
        this.fetchHeroes(false);
    },

    toggleRole(role) {
        this.selectedRole = this.selectedRole === role ? '' : role;
        this.fetchHeroes(true);
    },

    getRoleColor(role) {
        const colors = {
            'Tank':      'text-sky-400 border-sky-400/30 bg-sky-400/10',
            'Fighter':   'text-orange-400 border-orange-400/30 bg-orange-400/10',
            'Assassin':  'text-rose-400 border-rose-400/30 bg-rose-400/10',
            'Mage':      'text-violet-400 border-violet-400/30 bg-violet-400/10',
            'Marksman':  'text-amber-400 border-amber-400/30 bg-amber-400/10',
            'Support':   'text-emerald-400 border-emerald-400/30 bg-emerald-400/10',
        };
        return colors[role] || 'text-slate-400 border-slate-400/30 bg-slate-400/10';
    },

    getDifficultyColor(diff) {
        const d = {
            'Easy':   'text-emerald-400',
            'Medium': 'text-amber-400',
            'Hard':   'text-rose-400',
        };
        return d[diff] || 'text-slate-400';
    }
}">

    {{-- ── PAGE HERO BANNER ─────────────────────────────────────────────── --}}
    <div class="relative overflow-hidden border-b border-white/5 bg-gradient-to-b from-sky-950/20 via-brand-dark to-brand-dark pt-20 pb-16">
        {{-- BG grid --}}
        <div class="absolute inset-0 bg-grid-pattern opacity-[0.04] pointer-events-none"></div>
        {{-- glow blobs --}}
        <div class="absolute -top-24 -left-24 w-[500px] h-[500px] bg-sky-500/5 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -right-24 w-[400px] h-[400px] bg-brand-neon/5 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="flex flex-col md:flex-row items-start md:items-end justify-between gap-6">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-px h-8 bg-gradient-to-b from-brand-neon to-transparent"></div>
                        <span class="text-xs font-mono-gaming font-bold text-brand-neon uppercase tracking-[0.25em]">Champion Database</span>
                    </div>
                    <h1 class="text-5xl sm:text-6xl font-black tracking-tight text-white font-display uppercase leading-none">
                        All Heroes
                    </h1>
                    <p class="text-slate-400 mt-4 text-sm max-w-lg leading-relaxed">
                        Jelajahi seluruh roster hero Honor of Kings. Filter berdasarkan role, cari nama champion, dan temukan build terbaik untuk menguasai meta.
                    </p>
                </div>
                <div class="flex items-center gap-4 text-sm font-mono-gaming">
                    <div class="text-center px-5 py-3 glass-panel rounded-xl border border-white/5">
                        <div class="text-2xl font-black text-brand-neon" x-text="total">—</div>
                        <div class="text-3xs text-slate-500 uppercase tracking-widest mt-0.5">Total Heroes</div>
                    </div>
                    <div class="text-center px-5 py-3 glass-panel rounded-xl border border-white/5">
                        <div class="text-2xl font-black text-cyan-400">6</div>
                        <div class="text-3xs text-slate-500 uppercase tracking-widest mt-0.5">Roles</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        {{-- ── FILTER PANEL ─────────────────────────────────────────────────── --}}
        <div class="glass-panel border border-white/5 rounded-2xl p-5 mb-10">
            <div class="flex flex-col lg:flex-row gap-5 items-center">

                {{-- Search --}}
                <div class="relative w-full lg:max-w-xs">
                    <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input
                        type="text"
                        id="hero-search-input"
                        x-model="query"
                        @input.debounce.350ms="fetchHeroes(true)"
                        placeholder="Cari hero..."
                        class="w-full pl-11 pr-4 py-3 rounded-xl text-sm bg-brand-dark/80 border border-white/5 text-slate-100 placeholder-slate-600 focus:outline-none focus:border-brand-neon focus:ring-1 focus:ring-brand-neon/50 transition font-mono-gaming"
                    >
                </div>

                {{-- Divider --}}
                <div class="hidden lg:block w-px h-8 bg-white/5"></div>

                {{-- Role Chips --}}
                <div class="flex flex-wrap gap-2 flex-1">
                    @foreach(['Tank','Fighter','Assassin','Mage','Marksman','Support'] as $role)
                        @php
                            $roleColors = [
                                'Tank'     => ['active' => 'bg-sky-500 text-white border-sky-500',        'inactive' => 'text-sky-400 border-sky-400/20 bg-sky-400/5 hover:border-sky-400/40'],
                                'Fighter'  => ['active' => 'bg-orange-500 text-white border-orange-500',  'inactive' => 'text-orange-400 border-orange-400/20 bg-orange-400/5 hover:border-orange-400/40'],
                                'Assassin' => ['active' => 'bg-rose-500 text-white border-rose-500',      'inactive' => 'text-rose-400 border-rose-400/20 bg-rose-400/5 hover:border-rose-400/40'],
                                'Mage'     => ['active' => 'bg-violet-500 text-white border-violet-500',  'inactive' => 'text-violet-400 border-violet-400/20 bg-violet-400/5 hover:border-violet-400/40'],
                                'Marksman' => ['active' => 'bg-amber-500 text-white border-amber-500',    'inactive' => 'text-amber-400 border-amber-400/20 bg-amber-400/5 hover:border-amber-400/40'],
                                'Support'  => ['active' => 'bg-emerald-500 text-white border-emerald-500','inactive' => 'text-emerald-400 border-emerald-400/20 bg-emerald-400/5 hover:border-emerald-400/40'],
                            ];
                            $active   = $roleColors[$role]['active'];
                            $inactive = $roleColors[$role]['inactive'];
                        @endphp
                        <button
                            @click="toggleRole('{{ $role }}')"
                            :class="selectedRole === '{{ $role }}' ? '{{ $active }}' : '{{ $inactive }}'"
                            class="px-4 py-2 rounded-lg border text-xs font-mono-gaming font-bold uppercase tracking-wider transition duration-200 select-none cursor-pointer"
                            id="role-filter-{{ Str::lower($role) }}"
                        >
                            {{ $role }}
                        </button>
                    @endforeach
                </div>

                {{-- Reset button --}}
                <button
                    @click="query=''; selectedRole=''; fetchHeroes(true)"
                    x-show="query !== '' || selectedRole !== ''"
                    class="flex-shrink-0 text-xs text-slate-500 hover:text-white font-mono-gaming transition px-3 py-2 rounded-lg hover:bg-white/5"
                    style="display:none;"
                >
                    Reset
                </button>
            </div>
        </div>

        {{-- ── LOADING INITIAL ──────────────────────────────────────────────── --}}
        <div x-show="loading && heroes.length === 0" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-5" style="display:none;">
            @for($i = 0; $i < 12; $i++)
                <div class="rounded-xl overflow-hidden animate-pulse glass-panel border border-white/5">
                    <div class="aspect-[3/4] bg-slate-800/60"></div>
                    <div class="p-3 space-y-2">
                        <div class="h-3 bg-slate-800 rounded w-3/4"></div>
                        <div class="h-2 bg-slate-800 rounded w-1/2"></div>
                    </div>
                </div>
            @endfor
        </div>

        {{-- ── EMPTY STATE ──────────────────────────────────────────────────── --}}
        <div x-show="!loading && heroes.length === 0" class="text-center py-24" style="display:none;">
            <div class="w-20 h-20 rounded-full bg-slate-800/50 flex items-center justify-center mx-auto mb-6">
                <svg class="w-8 h-8 text-slate-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <h3 class="text-base font-bold text-slate-300 font-mono-gaming uppercase tracking-wider">No Heroes Found</h3>
            <p class="mt-2 text-sm text-slate-500">Coba ubah filter atau kata kunci pencarian.</p>
            <button @click="query=''; selectedRole=''; fetchHeroes(true)" class="mt-6 px-6 py-2.5 text-xs font-mono-gaming font-bold uppercase tracking-wider bg-brand-neon text-brand-dark rounded-lg hover:bg-brand-neon/90 transition">
                Reset Filters
            </button>
        </div>

        {{-- ── HEROES GRID ──────────────────────────────────────────────────── --}}
        <div x-show="heroes.length > 0" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-5" style="display:none;">
            <template x-for="hero in heroes" :key="hero.id">
                <a :href="'/heroes/' + hero.slug"
                   class="group glass-panel border border-white/5 hover:border-brand-neon/40 rounded-xl overflow-hidden transition duration-300 flex flex-col glow-neon-hover relative"
                >
                    {{-- Portrait --}}
                    <div class="aspect-[3/4] bg-slate-900 relative overflow-hidden">
                        <img
                            :src="hero.image_url"
                            :alt="hero.name"
                            class="w-full h-full object-cover group-hover:scale-110 transition duration-700 ease-out"
                        >
                        {{-- gradient --}}
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/20 to-transparent opacity-90 group-hover:opacity-75 transition duration-300"></div>

                        {{-- Difficulty dot --}}
                        <div class="absolute top-3 right-3 flex items-center gap-1">
                            <span
                                class="text-3xs font-mono-gaming font-extrabold uppercase px-2 py-0.5 rounded-md bg-black/60 border border-white/10 tracking-wider"
                                :class="getDifficultyColor(hero.difficulty)"
                                x-text="hero.difficulty"
                            ></span>
                        </div>

                        {{-- Role badge --}}
                        <span
                            class="absolute bottom-3 left-3 text-4xs font-mono-gaming font-extrabold uppercase px-2 py-0.5 rounded border tracking-widest"
                            :class="getRoleColor(hero.role)"
                            x-text="hero.role"
                        ></span>
                    </div>

                    {{-- Info --}}
                    <div class="p-3 flex-1 flex flex-col justify-between bg-brand-dark/60 border-t border-white/5">
                        <h3
                            class="font-bold text-sm text-slate-100 group-hover:text-brand-neon transition truncate"
                            x-text="hero.name"
                        ></h3>
                        <div class="flex items-center justify-between mt-1">
                            <span class="text-3xs text-slate-600 font-mono-gaming uppercase tracking-wider">specialty</span>
                            <span class="text-3xs text-slate-400 font-mono-gaming font-semibold truncate max-w-[90px] uppercase" x-text="hero.specialty"></span>
                        </div>
                    </div>

                    {{-- Hover glow line --}}
                    <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-transparent via-brand-neon/60 to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
                </a>
            </template>

            {{-- Load more skeleton placeholders (while loading more) --}}
            <template x-if="loadingMore">
                <template x-for="i in 6" :key="'skeleton-'+i">
                    <div class="rounded-xl overflow-hidden animate-pulse glass-panel border border-white/5">
                        <div class="aspect-[3/4] bg-slate-800/60"></div>
                        <div class="p-3 space-y-2">
                            <div class="h-3 bg-slate-800 rounded w-3/4"></div>
                            <div class="h-2 bg-slate-800 rounded w-1/2"></div>
                        </div>
                    </div>
                </template>
            </template>
        </div>

        {{-- ── LOAD MORE BUTTON ─────────────────────────────────────────────── --}}
        <div x-show="hasMore && !loading" class="flex flex-col items-center mt-12 gap-3" style="display:none;">
            <p class="text-xs text-slate-500 font-mono-gaming" x-text="`Showing ${heroes.length} of ${total} heroes`"></p>
            <button
                id="load-more-heroes-btn"
                @click="loadMore()"
                :disabled="loadingMore"
                class="relative group inline-flex items-center gap-3 px-10 py-3.5 rounded-xl text-sm font-mono-gaming font-bold uppercase tracking-widest border border-brand-neon/30 text-brand-neon hover:bg-brand-neon hover:text-brand-dark transition duration-300 disabled:opacity-50 disabled:cursor-not-allowed overflow-hidden"
            >
                <span class="absolute inset-0 bg-brand-neon/5 group-hover:bg-transparent transition duration-300"></span>
                <svg x-show="!loadingMore" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                </svg>
                <svg x-show="loadingMore" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
                </svg>
                <span x-text="loadingMore ? 'Loading...' : 'Load More Heroes'"></span>
            </button>
        </div>

        {{-- All loaded indicator --}}
        <div x-show="!hasMore && heroes.length > 0 && !loading" class="flex items-center justify-center mt-12 gap-4" style="display:none;">
            <div class="flex-1 h-px bg-gradient-to-r from-transparent via-white/10 to-transparent max-w-xs"></div>
            <span class="text-xs text-slate-600 font-mono-gaming uppercase tracking-widest" x-text="`All ${total} heroes loaded`"></span>
            <div class="flex-1 h-px bg-gradient-to-r from-transparent via-white/10 to-transparent max-w-xs"></div>
        </div>

    </div>
</div>
@endsection