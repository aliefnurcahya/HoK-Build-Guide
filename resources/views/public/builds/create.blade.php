@extends('layouts.app')

@section('title', 'Create Build - HOK Build Guide')

@section('content')
<div class="bg-brand-dark min-h-screen py-10 relative">
    {{-- Ambient light background decoration --}}
    <div class="absolute top-0 left-0 w-96 h-96 bg-brand-neon/3 blur-[120px] rounded-full pointer-events-none"></div>
    <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-cyan-500/3 blur-[140px] rounded-full pointer-events-none"></div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10"
        x-data="{
            selectedItems: [],
            totalStats: {},
            selectedHeroId: {{ old('hero_id', 0) }},
            fourSkillHeroes: [534, 543, 542, 498, 489, 540, 557, 561, 478],
            get hasFourSkills() { return this.fourSkillHeroes.includes(Number(this.selectedHeroId)); },
            updateStats() {
                let stats = {};
                this.selectedItems.forEach(id => {
                    const el = document.querySelector(`[data-item-id='${id}']`);
                    if (!el) return;
                    try {
                        const itemStats = JSON.parse(el.dataset.stats || '{}');
                        Object.entries(itemStats).forEach(([k,v]) => {
                            stats[k] = (stats[k] || 0) + Number(v);
                        });
                    } catch(e) {}
                });
                this.totalStats = stats;
            },
            toggleItem(id, el) {
                const idx = this.selectedItems.indexOf(id);
                if (idx > -1) {
                    this.selectedItems.splice(idx, 1);
                    el.classList.remove('ring-2','ring-brand-neon','shadow-neon-sm');
                } else if (this.selectedItems.length < 6) {
                    this.selectedItems.push(id);
                    el.classList.add('ring-2','ring-brand-neon','shadow-neon-sm');
                }
                this.updateStats();
            }
        }">

        <div class="mb-10">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-px h-6 bg-gradient-to-b from-brand-neon to-transparent"></div>
                <span class="text-3xs font-mono-gaming font-bold text-brand-neon uppercase tracking-[0.2em]">Strategy Creator</span>
            </div>
            <h1 class="text-3xl font-extrabold text-white tracking-tight font-gaming">Create New Build</h1>
            <p class="text-slate-400 text-sm mt-2">Rancang build hero andalanmu dan bagikan ke komunitas.</p>
        </div>

        @if($errors->any())
            <div class="mb-6 glass-panel p-4 rounded-xl border border-red-500/30">
                <ul class="list-disc list-inside text-sm text-red-400 space-y-1 font-mono-gaming">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('builds.store') }}" class="space-y-6">
            @csrf

            <!-- Basic Info -->
            <div class="glass-panel p-6 rounded-2xl space-y-5">
                <h2 class="text-xs font-extrabold uppercase tracking-widest text-brand-neon font-mono-gaming">≫ Basic Information</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-3xs font-bold text-slate-400 uppercase tracking-wider font-mono-gaming mb-2">Hero <span class="text-red-400">*</span></label>
                        <select name="hero_id" required x-model="selectedHeroId" class="w-full px-4 py-2.5 rounded-xl text-sm glass-input transition">
                            <option value="">Pilih Hero...</option>
                            @foreach($heroes as $hero)
                                <option value="{{ $hero->id }}" @selected(old('hero_id') == $hero->id)>{{ $hero->name }} ({{ $hero->role }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-3xs font-bold text-slate-400 uppercase tracking-wider font-mono-gaming mb-2">Build Title <span class="text-red-400">*</span></label>
                        <input type="text" name="title" value="{{ old('title') }}" required
                            placeholder="e.g. Late Game Carry Build"
                            class="w-full px-4 py-2.5 rounded-xl text-sm glass-input placeholder-slate-600 transition">
                    </div>
                </div>

                <div>
                    <label class="block text-3xs font-bold text-slate-400 uppercase tracking-wider font-mono-gaming mb-2">Description <span class="text-red-400">*</span></label>
                    <textarea name="description" rows="3" required placeholder="Jelaskan strategi dan cara penggunaan build ini..."
                        class="w-full px-4 py-2.5 rounded-xl text-sm glass-input placeholder-slate-600 transition resize-none">{{ old('description') }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-3xs font-bold text-slate-400 uppercase tracking-wider font-mono-gaming mb-2">Playstyle <span class="text-red-400">*</span></label>
                        <select name="playstyle" required class="w-full px-4 py-2.5 rounded-xl text-sm glass-input transition">
                            @foreach(['Early','Mid','Late','AllAround'] as $ps)
                                <option value="{{ $ps }}" @selected(old('playstyle') === $ps)>{{ $ps }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-3xs font-bold text-slate-400 uppercase tracking-wider font-mono-gaming mb-2">Difficulty <span class="text-red-400">*</span></label>
                        <select name="difficulty" required class="w-full px-4 py-2.5 rounded-xl text-sm glass-input transition">
                            @foreach(['Easy','Medium','Hard'] as $d)
                                <option value="{{ $d }}" @selected(old('difficulty') === $d)>{{ $d }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-3xs font-bold text-slate-400 uppercase tracking-wider font-mono-gaming mb-2">Battle Spell</label>
                        <select name="battle_spell_id" class="w-full px-4 py-2.5 rounded-xl text-sm glass-input transition">
                            <option value="">None</option>
                            @foreach($battleSpells as $spell)
                                <option value="{{ $spell->id }}" @selected(old('battle_spell_id') == $spell->id)>{{ $spell->name }} ({{ $spell->cooldown }}s)</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Item Selection -->
            <div class="glass-panel p-6 rounded-2xl space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-xs font-extrabold uppercase tracking-widest text-brand-neon font-mono-gaming">≫ Select Items (max 6)</h2>
                    <span class="text-2xs font-mono-gaming uppercase tracking-wider text-slate-500" x-text="`${selectedItems.length}/6 selected`"></span>
                </div>

                <!-- Real-time Stats Preview -->
                <div x-show="selectedItems.length > 0" class="glass-panel border-brand-neon/10 rounded-xl p-4">
                    <h3 class="text-3xs font-extrabold uppercase tracking-wider text-cyan-400 font-mono-gaming mb-3">Total Stats from Items</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                        <template x-for="[stat, val] in Object.entries(totalStats)" :key="stat">
                            <div class="flex justify-between text-2xs bg-brand-dark/50 px-3 py-1.5 rounded-lg border border-white/5 font-mono-gaming">
                                <span class="text-slate-400 capitalize" x-text="stat.replace(/_/g,' ')"></span>
                                <span class="font-extrabold text-brand-neon" x-text="'+' + val"></span>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Hidden inputs for item order -->
                <template x-for="(id, idx) in selectedItems" :key="idx">
                    <input type="hidden" :name="`item_order[${idx}]`" :value="id">
                </template>

                <!-- Items grid grouped by category -->
                @php $categories = $items->groupBy('category'); @endphp
                @foreach($categories as $category => $catItems)
                    <div>
                        <h3 class="text-3xs font-extrabold uppercase tracking-widest text-slate-500 font-mono-gaming mb-3 border-b border-white/5 pb-1">{{ $category }}</h3>
                        <div class="flex flex-wrap gap-3">
                            @foreach($catItems as $item)
                                <div data-item-id="{{ $item->id }}"
                                    data-stats="{{ json_encode($item->stats) }}"
                                    @click="toggleItem({{ $item->id }}, $el)"
                                    :class="selectedItems.length >= 6 && !selectedItems.includes({{ $item->id }}) ? 'opacity-40 cursor-not-allowed' : 'cursor-pointer'"
                                    class="relative group transition rounded-xl border border-white/10 hover:border-brand-neon/50 overflow-hidden">
                                    <div class="w-14 h-14 bg-brand-dark flex items-center justify-center">
                                        <img src="{{ $item->icon_url }}" alt="{{ $item->name }}" class="w-full h-full object-cover" onerror="this.parentElement.innerHTML='<span class=\'text-2xl font-black text-slate-700\'>{{ substr($item->name,0,1) }}</span>'">
                                    </div>
                                    <div class="absolute bottom-0 left-0 right-0 bg-brand-dark/95 p-1 text-center opacity-0 group-hover:opacity-100 transition">
                                        <span class="text-[0.5rem] font-mono-gaming leading-none block font-bold text-slate-300 truncate">{{ $item->name }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Skill Order -->
            <div class="glass-panel p-6 rounded-2xl" x-data="{
                skillOrder: Array(15).fill('S1')
            }">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-xs font-extrabold uppercase tracking-widest text-brand-neon font-mono-gaming">≫ Skill Order (15 levels)</h2>
                    <span x-show="hasFourSkills"
                        class="text-3xs font-bold font-mono-gaming uppercase tracking-wider px-2.5 py-1 rounded-full bg-violet-900/60 border border-violet-500/40 text-violet-300">
                        ✦ 4 Skills Hero
                    </span>
                </div>
                <div class="flex flex-wrap gap-2">
                    <template x-for="(skill, idx) in skillOrder" :key="idx">
                        <div class="flex flex-col items-center gap-1">
                            <select :name="`skill_order[${idx}]`"
                                x-model="skillOrder[idx]"
                                class="w-14 py-1.5 text-center text-2xs font-extrabold rounded-lg glass-input cursor-pointer focus:border-brand-neon transition">
                                <option value="S1">S1</option>
                                <option value="S2">S2</option>
                                <template x-if="hasFourSkills">
                                    <option value="S3">S3</option>
                                </template>
                                <option value="ULT">ULT</option>
                            </select>
                            <span class="text-4xs text-slate-500 font-mono-gaming font-bold">Lv.@{{ idx+1 }}</span>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Arcana Config -->
            <div class="glass-panel p-6 rounded-2xl" x-data="{ arcanaSlots: [{arcana_id:'',count:10},{arcana_id:'',count:10},{arcana_id:'',count:10}] }">
                <h2 class="text-xs font-extrabold uppercase tracking-widest text-brand-neon font-mono-gaming mb-5">≫ Arcana Setup (Tier 3)</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <template x-for="(slot, idx) in arcanaSlots" :key="idx">
                        <div class="space-y-2">
                            <label class="text-3xs font-bold text-slate-400 uppercase tracking-wider font-mono-gaming" x-text="`Arcana Slot ${idx + 1}`"></label>
                            <select :name="`arcana_config[tier3][${idx}][arcana_id]`" x-model="slot.arcana_id"
                                class="w-full px-3 py-2 rounded-xl text-xs glass-input focus:border-brand-neon transition">
                                <option value="">Select Arcana...</option>
                                @foreach($arcanas->where('tier','3') as $arcana)
                                    <option value="{{ $arcana->id }}">{{ $arcana->name }}</option>
                                @endforeach
                            </select>
                            <input type="hidden" :name="`arcana_config[tier3][${idx}][count]`" value="10">
                        </div>
                    </template>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="flex flex-wrap gap-3 justify-end pt-2">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2.5 bg-transparent hover:bg-white/5 text-slate-300 border border-white/10 hover:border-white/20 font-bold uppercase font-mono-gaming tracking-wider py-3.5 px-7 rounded-xl text-xs transition duration-300">Cancel</a>
                <button type="submit" name="draft" value="1" class="inline-flex items-center gap-2.5 bg-transparent hover:bg-brand-neon/10 text-brand-neon border border-brand-neon/25 hover:border-brand-neon font-bold uppercase font-mono-gaming tracking-wider py-3.5 px-7 rounded-xl text-xs transition duration-300">
                    Save as Draft
                </button>
                <button type="submit" name="publish" value="1" class="inline-flex items-center gap-2.5 bg-brand-neon hover:bg-brand-neon/90 text-brand-dark font-extrabold uppercase font-mono-gaming tracking-wider py-3.5 px-8 rounded-xl text-xs shadow-lg shadow-brand-neon/20 hover:shadow-brand-neon/40 transition duration-300">
                    Publish Build
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
