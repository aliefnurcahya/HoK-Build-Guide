@extends('layouts.admin')

@section('title', 'Edit Tier List: ' . $tierList->title . ' - Admin')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
@endpush

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-100">Arrange Tier List</h1>
        <p class="text-sm text-slate-500">{{ $tierList->title }} &mdash; Patch {{ $tierList->patch_version }}</p>
    </div>
    <div class="flex gap-3">
        <button onclick="saveTierList()" id="save-btn" class="px-5 py-2.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm rounded-xl transition shadow-lg shadow-amber-500/20">
            💾 Save Order
        </button>
        <a href="{{ route('admin.tierlists.index') }}" class="px-4 py-2.5 border border-slate-700 text-slate-300 font-bold text-sm rounded-xl transition hover:border-slate-500">&larr; Back</a>
    </div>
</div>

<!-- Meta Info Form -->
<form method="POST" action="{{ route('admin.tierlists.update', $tierList->id) }}" class="mb-6">
    @csrf @method('PUT')
    <div class="glass-panel p-5 rounded-2xl space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-400 mb-2">Title</label>
                <input type="text" name="title" value="{{ $tierList->title }}" required class="w-full px-3 py-2 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-100 focus:outline-none focus:border-amber-500 transition">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 mb-2">Patch Version</label>
                <input type="text" name="patch_version" value="{{ $tierList->patch_version }}" required class="w-full px-3 py-2 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-100 focus:outline-none focus:border-amber-500 transition">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 mb-2">Description</label>
                <input type="text" name="description" value="{{ $tierList->description }}" class="w-full px-3 py-2 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-100 focus:outline-none focus:border-amber-500 transition">
            </div>
        </div>
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <input type="checkbox" name="is_published" id="is_published" value="1" {{ $tierList->is_published ? 'checked' : '' }} class="w-4 h-4 rounded border-slate-700 bg-slate-900 text-amber-500 focus:ring-amber-500">
                <label for="is_published" class="text-sm font-bold text-slate-300">Published</label>
            </div>
            <button type="submit" class="px-5 py-2 bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-300 font-bold text-sm rounded-xl transition">Update Meta Info</button>
        </div>
    </div>
</form>

<div id="save-status" class="mb-4 text-xs font-bold text-emerald-400 hidden">✓ Tier list saved successfully!</div>

<!-- Drag-and-Drop Tier Board -->
<div class="space-y-3 mb-6">
    @php
        $tierColors = [
            'S' => ['label' => 'bg-red-600', 'bg' => 'bg-red-950/20 border-red-700/30'],
            'A' => ['label' => 'bg-amber-600', 'bg' => 'bg-amber-950/20 border-amber-700/30'],
            'B' => ['label' => 'bg-cyan-600', 'bg' => 'bg-cyan-950/20 border-cyan-700/30'],
            'C' => ['label' => 'bg-blue-700', 'bg' => 'bg-blue-950/20 border-blue-700/30'],
            'D' => ['label' => 'bg-slate-700', 'bg' => 'bg-slate-800/30 border-slate-700'],
        ];
    @endphp

    @foreach($tiers as $tier)
    @php $c = $tierColors[$tier]; @endphp
    <div class="flex gap-0 rounded-2xl border {{ $c['bg'] }} overflow-hidden min-h-[80px]">
        <div class="{{ $c['label'] }} flex items-center justify-center w-16 shrink-0 cursor-default">
            <span class="text-2xl font-black text-white drop-shadow-lg">{{ $tier }}</span>
        </div>
        <div id="tier-{{ $tier }}"
             data-tier="{{ $tier }}"
             class="tier-zone flex flex-wrap gap-3 p-4 flex-grow"
             style="min-height:80px">
            @foreach($rankedHeroes[$tier] ?? [] as $entry)
                @php $hero = $entry->hero; @endphp
                @if($hero)
                <div class="hero-chip group cursor-grab active:cursor-grabbing select-none"
                     data-hero-id="{{ $hero->id }}"
                     data-notes="{{ $entry->notes ?? '' }}">
                    <div class="flex items-center gap-2 bg-slate-800 hover:bg-slate-700 border border-slate-700 hover:border-amber-500/50 rounded-xl px-3 py-1.5 transition">
                        <div class="w-8 h-8 rounded-lg overflow-hidden border border-slate-600 shrink-0">
                            @if($hero->image)
                                <img src="{{ $hero->image_url }}" alt="{{ $hero->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-xs font-black text-slate-600">{{ substr($hero->name,0,1) }}</div>
                            @endif
                        </div>
                        <span class="text-xs font-bold text-slate-200 whitespace-nowrap">{{ $hero->name }}</span>
                        <button type="button" onclick="removeHero(this)" class="text-slate-600 hover:text-red-400 transition ml-1 text-xs">&times;</button>
                    </div>
                </div>
                @endif
            @endforeach
        </div>
    </div>
    @endforeach
</div>

<!-- Unplaced Heroes Pool -->
<div class="glass-panel p-6 rounded-2xl">
    <h2 class="text-sm font-extrabold uppercase tracking-widest text-slate-400 mb-4">Hero Pool — Drag to Tier</h2>
    <div id="hero-pool" class="flex flex-wrap gap-3">
        @forelse($unrankedHeroes as $hero)
            <div class="hero-chip group cursor-grab active:cursor-grabbing select-none"
                 data-hero-id="{{ $hero->id }}"
                 data-notes="">
                <div class="flex items-center gap-2 bg-slate-800 hover:bg-slate-700 border border-slate-700 hover:border-cyan-500/50 rounded-xl px-3 py-1.5 transition">
                    <div class="w-8 h-8 rounded-lg overflow-hidden border border-slate-600 shrink-0">
                        @if($hero->image)
                            <img src="{{ $hero->image_url }}" alt="{{ $hero->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-xs font-black text-slate-600">{{ substr($hero->name,0,1) }}</div>
                        @endif
                    </div>
                    <span class="text-xs font-bold text-slate-400">{{ $hero->name }}</span>
                </div>
            </div>
        @empty
            <p class="text-2xs text-slate-700 italic py-3">All heroes have been placed.</p>
        @endforelse
    </div>
</div>

@push('scripts')
<script>
const TIERLIST_ID = {{ $tierList->id }};
const CSRF = document.querySelector('meta[name="csrf-token"]').content;
const tierNames = ['S','A','B','C','D'];

// Initialize SortableJS for each tier zone
tierNames.forEach(tier => {
    Sortable.create(document.getElementById(`tier-${tier}`), {
        group: 'heroes', animation: 180, ghostClass: 'opacity-30'
    });
});
Sortable.create(document.getElementById('hero-pool'), {
    group: 'heroes', animation: 180, ghostClass: 'opacity-30'
});

function removeHero(btn) {
    document.getElementById('hero-pool').appendChild(btn.closest('.hero-chip'));
}

async function saveTierList() {
    const btn = document.getElementById('save-btn');
    btn.textContent = '⏳ Saving...';
    btn.disabled = true;

    const entries = [];
    tierNames.forEach(tier => {
        document.getElementById(`tier-${tier}`).querySelectorAll('.hero-chip').forEach((chip, idx) => {
            entries.push({ hero_id: parseInt(chip.dataset.heroId), tier, sort_order: idx + 1, notes: chip.dataset.notes || '' });
        });
    });

    try {
        const res = await fetch(`/admin/tierlists/${TIERLIST_ID}/arrange`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify({ entries })
        });
        if (res.ok) {
            const status = document.getElementById('save-status');
            status.classList.remove('hidden');
            setTimeout(() => status.classList.add('hidden'), 3000);
        }
    } catch(e) { alert('Failed to save. Please try again.'); }

    btn.textContent = '💾 Save Order';
    btn.disabled = false;
}
</script>
@endpush
@endsection
