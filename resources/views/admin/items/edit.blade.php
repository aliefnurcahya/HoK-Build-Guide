@extends('layouts.admin')

@section('title', 'Edit ' . $item->name . ' - Admin')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <h1 class="text-2xl font-extrabold text-slate-100">Edit Item: {{ $item->name }}</h1>
    <a href="{{ route('admin.items.index') }}" class="text-sm text-slate-400 hover:text-amber-400">&larr; Back</a>
</div>

@if($errors->any())
    <div class="mb-6 p-4 rounded-xl border border-red-500/30 bg-red-950/20">
        <ul class="list-disc list-inside text-sm text-red-400 space-y-1">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.items.update', $item->id) }}" enctype="multipart/form-data" class="space-y-6">
    @csrf @method('PUT')

    {{-- Basic Info --}}
    <div class="glass-panel p-6 rounded-2xl space-y-5">
        <h2 class="text-sm font-extrabold uppercase tracking-widest text-amber-500">Item Details</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-400 mb-2">Name <span class="text-red-400">*</span></label>
                <input type="text" name="name" value="{{ old('name', $item->name) }}" required
                    class="w-full px-4 py-2.5 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-100 focus:outline-none focus:border-amber-500 transition">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 mb-2">Category <span class="text-red-400">*</span></label>
                <select name="category" required class="w-full px-4 py-2.5 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-100 focus:outline-none focus:border-amber-500 transition">
                    @foreach(['Attack','Defense','Magic','Movement','Jungling','Support'] as $cat)
                        <option value="{{ $cat }}" @selected($item->category===$cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-400 mb-2">Gold Cost <span class="text-red-400">*</span></label>
                <input type="number" name="gold_cost" value="{{ old('gold_cost', $item->gold_cost) }}" min="0" required
                    class="w-full px-4 py-2.5 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-100 focus:outline-none focus:border-amber-500 transition">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 mb-2">Replace Icon</label>
                @if($item->icon)
                    <div class="flex items-center gap-3 mb-2">
                        <img src="{{ $item->icon_url }}" alt="" class="w-10 h-10 rounded-lg border border-slate-700 object-cover">
                        <span class="text-2xs text-slate-500">Current icon</span>
                    </div>
                @endif
                <input type="file" name="icon" accept="image/*"
                    class="w-full px-3 py-2 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-300 file:mr-3 file:py-1 file:px-2 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-amber-500 file:text-slate-950 hover:file:bg-amber-400 focus:outline-none">
            </div>
        </div>
    </div>

    {{-- Stats --}}
    <div class="glass-panel p-6 rounded-2xl space-y-5">
        <h2 class="text-sm font-extrabold uppercase tracking-widest text-amber-500">Item Stats</h2>
        <p class="text-2xs text-slate-500">Leave a field at 0 or blank to omit that stat.</p>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @php
            $statFields = [
                'physical_attack'       => 'Physical Attack',
                'magic_attack'          => 'Magic Attack',
                'max_hp'                => 'Max HP',
                'physical_defense'      => 'Physical Defense',
                'magic_defense'         => 'Magic Defense',
                'attack_speed'          => 'Attack Speed (%)',
                'crit_rate'             => 'Crit Rate (%)',
                'crit_damage'           => 'Crit Damage (%)',
                'movement_speed'        => 'Movement Speed (%)',
                'cooldown_reduction'    => 'Cooldown Reduction (%)',
                'physical_lifesteal'    => 'Physical Lifesteal (%)',
                'magic_lifesteal'       => 'Magic Lifesteal (%)',
                'physical_penetration'  => 'Physical Penetration',
                'magic_penetration'     => 'Magic Penetration',
                'hp_regen'              => 'HP Regen',
            ];
            $currentStats = old('stats', $item->stats ?? []);
            @endphp
            @foreach($statFields as $key => $label)
            <div>
                <label class="block text-2xs font-bold text-slate-500 mb-1">{{ $label }}</label>
                <input type="number" name="stats[{{ $key }}]"
                    value="{{ $currentStats[$key] ?? '' }}"
                    step="0.01" min="0"
                    placeholder="0"
                    class="w-full px-3 py-2 rounded-lg text-sm bg-slate-900 border border-slate-800 text-slate-200 focus:outline-none focus:border-amber-500 transition">
            </div>
            @endforeach
        </div>
    </div>

    {{-- Passive / Active --}}
    <div class="glass-panel p-6 rounded-2xl space-y-5">
        <h2 class="text-sm font-extrabold uppercase tracking-widest text-amber-500">Passive / Active</h2>
        <div>
            <label class="block text-xs font-bold text-slate-400 mb-2">Passive Name</label>
            <input type="text" name="passive_name" value="{{ old('passive_name', $item->passive_name) }}"
                class="w-full px-4 py-2.5 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-100 focus:outline-none focus:border-amber-500 transition">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-400 mb-2">Passive Description</label>
            <textarea name="passive_description" rows="3"
                class="w-full px-4 py-2.5 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-100 focus:outline-none focus:border-amber-500 transition resize-none">{{ old('passive_description', $item->passive_description) }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-400 mb-2">Active Description</label>
            <textarea name="active_description" rows="3"
                class="w-full px-4 py-2.5 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-100 focus:outline-none focus:border-amber-500 transition resize-none">{{ old('active_description', $item->active_description) }}</textarea>
        </div>
        <div class="flex items-center gap-3">
            <input type="checkbox" name="is_active" id="is_active" value="1" @checked(old('is_active', $item->is_active))
                class="w-4 h-4 rounded border-slate-700 text-amber-500 focus:ring-amber-500">
            <label for="is_active" class="text-sm text-slate-300">Active (visible to users)</label>
        </div>
    </div>

    <div class="flex gap-4 justify-end">
        <a href="{{ route('admin.items.index') }}" class="px-6 py-3 border border-slate-700 text-slate-300 font-bold rounded-xl text-sm transition hover:border-slate-500">Cancel</a>
        <button type="submit" class="px-6 py-3 bg-amber-500 hover:bg-amber-400 text-slate-950 font-black rounded-xl text-sm shadow-lg shadow-amber-500/20 transition">Update Item</button>
    </div>
</form>
@endsection
