@extends('layouts.app')

@section('title', $build->title . ' - HOK Build Guide')

@section('content')
<div class="bg-brand-dark min-h-screen py-10 relative">
    {{-- Ambient light background decoration --}}
    <div class="absolute top-0 left-0 w-96 h-96 bg-brand-neon/3 blur-[120px] rounded-full pointer-events-none"></div>
    <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-purple-500/3 blur-[140px] rounded-full pointer-events-none"></div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <!-- Breadcrumb -->
        <nav class="text-2xs text-slate-500 mb-6 flex items-center gap-2 font-mono-gaming uppercase tracking-wider">
            <a href="{{ route('builds.index') }}" class="hover:text-brand-neon transition">Builds</a>
            <span>/</span>
            <a href="{{ route('heroes.show', $build->hero->slug) }}" class="hover:text-brand-neon transition">{{ $build->hero->name }}</a>
            <span>/</span>
            <span class="text-slate-400">{{ $build->title }}</span>
        </nav>

        <!-- Build Header -->
        <div class="glass-panel-neon p-8 rounded-2xl mb-8 relative overflow-hidden">
            <div class="absolute -top-16 -right-16 w-48 h-48 bg-brand-neon/5 rounded-full blur-3xl pointer-events-none"></div>
            <div class="flex flex-col md:flex-row justify-between gap-6 relative z-10">
                <div class="flex-grow">
                    <div class="flex flex-wrap gap-2 mb-3">
                        <span class="text-3xs font-extrabold uppercase px-2 py-0.5 rounded border border-slate-800 bg-brand-dark text-slate-400 font-mono-gaming tracking-wider">{{ $build->playstyle }}</span>
                        <span class="text-3xs font-extrabold uppercase px-2 py-0.5 rounded border border-slate-800 bg-brand-dark text-slate-400 font-mono-gaming tracking-wider">{{ $build->difficulty }}</span>
                        @if($build->patch_version)
                            <span class="text-3xs font-extrabold uppercase px-2 py-0.5 rounded border border-brand-neon/30 bg-brand-neon/10 text-brand-neon font-mono-gaming tracking-wider">Patch {{ $build->patch_version }}</span>
                        @endif
                    </div>

                    <h1 class="text-3xl sm:text-4xl font-black text-white mb-3 font-gaming uppercase tracking-wide">{{ $build->title }}</h1>
                    <p class="text-slate-400 text-sm leading-relaxed max-w-2xl">{{ $build->description }}</p>

                    <!-- Author -->
                    <div class="flex items-center gap-3 mt-6 pt-6 border-t border-white/5">
                        <img src="{{ $build->user->avatar_url }}" class="w-8 h-8 rounded-full border border-slate-800" alt="{{ $build->user->name }}">
                        <div>
                            <span class="text-xs font-bold text-slate-300">{{ $build->user->name }}</span>
                            <div class="text-3xs text-slate-500 font-mono-gaming uppercase mt-0.5">{{ $build->created_at->format('d M Y') }}</div>
                        </div>
                    </div>
                </div>

                <!-- Hero Card -->
                <div class="shrink-0 flex flex-col items-center gap-3">
                    <div class="w-24 h-24 rounded-xl border border-white/10 overflow-hidden bg-brand-dark shadow-xl hover:border-brand-neon/50 transition">
                        @if($build->hero->image)
                            <img src="{{ $build->hero->image_url }}" alt="{{ $build->hero->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-3xl font-black text-slate-700 bg-slate-900">{{ substr($build->hero->name,0,1) }}</div>
                        @endif
                    </div>
                    <a href="{{ route('heroes.show', $build->hero->slug) }}" class="text-xs font-extrabold text-brand-neon hover:text-brand-neon/80 font-mono-gaming uppercase tracking-wider transition">{{ $build->hero->name }}</a>

                    <!-- Like Button -->
                    @auth
                        <button id="like-btn" onclick="toggleBuildLike({{ $build->id }}, this)"
                            data-liked="{{ $build->liked_by_current_user ? 'true' : 'false' }}"
                            class="flex items-center gap-2 px-4 py-2 rounded-xl border transition text-xs font-extrabold uppercase font-mono-gaming tracking-wider
                                {{ $build->liked_by_current_user ? 'bg-red-950/30 border-red-500/30 text-red-400' : 'border-white/10 text-slate-400 hover:border-red-500/50 hover:text-red-400' }}">
                            <svg class="w-4 h-4 {{ $build->liked_by_current_user ? 'fill-current' : '' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                            <span id="likes-count">{{ $build->likes_count }}</span>
                        </button>
                    @else
                        <a href="{{ route('login') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl border border-white/10 text-slate-400 text-xs font-extrabold uppercase font-mono-gaming tracking-wider">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                            {{ $build->likes_count }}
                        </a>
                    @endauth

                    <div class="text-3xs text-slate-600 font-mono-gaming uppercase">{{ $build->views_count }} views</div>
                </div>
            </div>
        </div>

        <!-- Items Section -->
        <div class="glass-panel p-6 rounded-2xl mb-6">
            <h2 class="text-xs font-extrabold uppercase tracking-widest text-brand-neon font-mono-gaming mb-5">≫ Item Build</h2>
            @if($items->count())
                <div class="flex flex-wrap gap-4 items-center">
                    @foreach($items as $i => $item)
                        <div class="flex flex-col items-center gap-1.5">
                            <x-item-tooltip :item="$item" size="w-16 h-16" />
                            <span class="text-3xs text-slate-400 text-center max-w-[64px] leading-tight font-mono-gaming truncate">{{ $item->name }}</span>
                        </div>
                        @if(!$loop->last)
                            <div class="text-slate-600 text-xl font-thin hidden sm:block">&rsaquo;</div>
                        @endif
                    @endforeach
                </div>
            @else
                <p class="text-slate-500 text-sm font-mono-gaming">No items specified for this build.</p>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- Battle Spell -->
            <div class="glass-panel p-6 rounded-2xl">
                <h2 class="text-xs font-extrabold uppercase tracking-widest text-brand-neon font-mono-gaming mb-5">≫ Battle Spell</h2>
                @if($build->battleSpell)
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-xl border border-white/10 bg-brand-dark flex items-center justify-center text-2xl font-black text-slate-500 shadow-md">
                            {{ substr($build->battleSpell->name, 0, 1) }}
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-200 font-gaming">{{ $build->battleSpell->name }}</h3>
                            <p class="text-2xs text-slate-400 mt-1 leading-relaxed">{{ $build->battleSpell->description }}</p>
                            <span class="text-3xs font-bold font-mono-gaming text-brand-neon mt-1 block uppercase tracking-wider">CD: {{ $build->battleSpell->cooldown }}s</span>
                        </div>
                    </div>
                @else
                    <p class="text-slate-500 text-sm font-mono-gaming">No battle spell selected.</p>
                @endif
            </div>

            <!-- Skill Order -->
            <div class="glass-panel p-6 rounded-2xl">
                <h2 class="text-xs font-extrabold uppercase tracking-widest text-brand-neon font-mono-gaming mb-5">≫ Skill Order</h2>
                @if($build->skill_order)
                    <div class="flex flex-wrap gap-1.5">
                        @foreach($build->skill_order as $i => $skill)
                            <div class="flex flex-col items-center gap-0.5">
                                <span class="w-8 h-8 rounded-lg flex items-center justify-center text-2xs font-extrabold border
                                    @if($skill === 'ULT') bg-brand-neon text-brand-dark border-brand-neon shadow-neon-sm
                                    @elseif($skill === 'S1') bg-cyan-950/60 text-cyan-400 border-cyan-800/40
                                    @elseif($skill === 'S2') bg-purple-950/60 text-purple-400 border-purple-800/40
                                    @elseif($skill === 'S3') bg-amber-950/60 text-amber-400 border-amber-800/40
                                    @else bg-slate-900 text-slate-400 border-slate-800 @endif">
                                    {{ $skill }}
                                </span>
                                <span class="text-4xs text-slate-600 font-mono-gaming">{{ $i + 1 }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-slate-500 text-sm font-mono-gaming">No skill order specified.</p>
                @endif
            </div>
        </div>

        <!-- Arcana Config -->
        @if($arcanas->count())
        <div class="glass-panel p-6 rounded-2xl mb-6">
            <h2 class="text-xs font-extrabold uppercase tracking-widest text-brand-neon font-mono-gaming mb-5">≫ Arcana Setup</h2>
            <div class="flex flex-wrap gap-3">
                @foreach($build->arcana_config['tier3'] ?? [] as $arcanaData)
                    @php $arcana = $arcanas->firstWhere('id', $arcanaData['arcana_id']); @endphp
                    @if($arcana)
                        <div class="flex items-center gap-2 glass-panel-neon px-3.5 py-2 rounded-xl">
                            <span class="text-xs font-black text-brand-neon font-mono-gaming">×{{ $arcanaData['count'] }}</span>
                            <span class="text-xs font-bold text-slate-200 font-mono-gaming">{{ $arcana->name }}</span>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
        @endif

        <!-- Comments Section (Lazy Load) -->
        <div class="glass-panel p-6 rounded-2xl" x-data="{
            comments: [],
            loaded: false,
            loading: false,
            newComment: '',
            async loadComments() {
                this.loading = true;
                const res = await fetch('/ajax/builds/{{ $build->id }}/comments');
                const data = await res.json();
                this.comments = data;
                this.loaded = true;
                this.loading = false;
            },
            async postComment() {
                if (!this.newComment.trim()) return;
                const res = await fetch('/ajax/builds/{{ $build->id }}/comment', {
                    method: 'POST',
                    headers: {'Content-Type':'application/json','X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content},
                    body: JSON.stringify({content: this.newComment})
                });
                if (res.status === 401) { window.location.href='/login'; return; }
                const comment = await res.json();
                this.comments.unshift(comment);
                this.newComment = '';
            }
        }">
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-xs font-extrabold uppercase tracking-widest text-brand-neon font-mono-gaming">≫ Comments</h2>
                <button x-show="!loaded" @click="loadComments()" class="text-xs font-bold text-cyan-400 hover:text-cyan-300 transition font-mono-gaming uppercase tracking-wider">
                    Load Comments &darr;
                </button>
            </div>

            <!-- Add Comment -->
            @auth
            <div class="flex gap-3 mb-6" x-show="loaded">
                <img src="{{ auth()->user()->avatar_url }}" class="w-8 h-8 rounded-full shrink-0 mt-1 border border-white/5" alt="">
                <div class="flex-grow">
                    <textarea x-model="newComment" rows="2" placeholder="Tulis komentarmu..."
                        class="w-full px-3 py-2 text-sm glass-input rounded-xl placeholder-slate-600 resize-none transition"></textarea>
                    <button @click="postComment()" class="mt-2 px-5 py-2 bg-brand-neon hover:bg-brand-neon/90 text-brand-dark font-extrabold uppercase font-mono-gaming tracking-wider text-2xs rounded-xl transition duration-300">Post Comment</button>
                </div>
            </div>
            @endauth

            <!-- Loading Spinner -->
            <div x-show="loading" class="py-8 text-center">
                <div class="animate-spin inline-block w-6 h-6 border-2 border-brand-neon border-t-transparent rounded-full"></div>
            </div>

            <!-- Comments List -->
            <div x-show="loaded && !loading" class="space-y-4">
                <template x-if="comments.length === 0">
                    <p class="text-slate-500 text-sm text-center py-6 font-mono-gaming">Belum ada komentar. Jadilah yang pertama!</p>
                </template>
                <template x-for="comment in comments" :key="comment.id">
                    <div class="flex gap-3">
                        <img :src="comment.user.avatar_url" class="w-8 h-8 rounded-full shrink-0 mt-1 border border-white/5">
                        <div class="flex-grow">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-xs font-bold text-slate-300" x-text="comment.user.name"></span>
                                <span class="text-3xs text-slate-500 font-mono-gaming uppercase" x-text="comment.created_at"></span>
                            </div>
                            <p class="text-xs text-slate-400 leading-relaxed" x-text="comment.content"></p>
                            <!-- Replies -->
                            <template x-if="comment.replies && comment.replies.length > 0">
                                <div class="mt-3 space-y-3 pl-4 border-l border-white/5">
                                    <template x-for="reply in comment.replies" :key="reply.id">
                                        <div class="flex gap-2">
                                            <img :src="reply.user.avatar_url" class="w-6 h-6 rounded-full shrink-0 mt-0.5 border border-white/5">
                                            <div>
                                                <span class="text-2xs font-bold text-slate-400" x-text="reply.user.name"></span>
                                                <span class="text-3xs text-slate-600 font-mono-gaming ml-1" x-text="reply.created_at"></span>
                                                <p class="text-2xs text-slate-500 leading-relaxed" x-text="reply.content"></p>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Prompt to load -->
            <div x-show="!loaded && !loading" class="py-8 text-center">
                <p class="text-slate-500 text-sm font-mono-gaming">Klik "Load Comments" untuk melihat diskusi.</p>
            </div>
        </div>

        <!-- Edit/Delete buttons for owner -->
        @auth
            @if(auth()->user()->id === $build->user_id || auth()->user()->hasRole(['admin','editor']))
            <div class="flex gap-3 mt-6">
                <a href="{{ route('builds.edit', $build->slug) }}" class="px-5 py-2.5 rounded-xl border border-brand-neon/25 hover:border-brand-neon/60 hover:bg-brand-neon/5 text-brand-neon text-xs font-extrabold uppercase font-mono-gaming tracking-wider transition">Edit Build</a>
                <form method="POST" action="{{ route('builds.destroy', $build->slug) }}" onsubmit="return confirm('Yakin ingin menghapus build ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="px-5 py-2.5 rounded-xl border border-red-500/30 text-red-400 hover:bg-red-500 hover:text-white text-xs font-extrabold uppercase font-mono-gaming tracking-wider transition">Delete</button>
                </form>
            </div>
            @endif
        @endauth

    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleBuildLike(buildId, button) {
    fetch(`/ajax/builds/${buildId}/like`, {
        method: 'POST',
        headers: {'Content-Type':'application/json','X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content}
    }).then(r => { if(r.status===401){window.location.href='/login';return;} return r.json(); })
    .then(data => {
        if(!data) return;
        document.getElementById('likes-count').textContent = data.likes_count;
        button.setAttribute('data-liked', data.liked ? 'true' : 'false');
        const svg = button.querySelector('svg');
        if(data.liked){
            button.classList.add('bg-red-950/30','border-red-500/30','text-red-400');
            button.classList.remove('border-white/10','text-slate-400');
            svg.classList.add('fill-current');
        } else {
            button.classList.remove('bg-red-950/30','border-red-500/30','text-red-400');
            button.classList.add('border-white/10','text-slate-400');
            svg.classList.remove('fill-current');
        }
    });
}
</script>
@endpush
