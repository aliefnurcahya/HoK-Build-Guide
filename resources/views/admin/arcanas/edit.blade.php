@extends('layouts.admin')

@section('title', 'Edit ' . $arcana->name . ' - Admin')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <h1 class="text-2xl font-extrabold text-slate-100">Edit Arcana: {{ $arcana->name }}</h1>
    <a href="{{ route('admin.arcanas.index') }}" class="text-sm text-slate-400 hover:text-amber-400">&larr; Back</a>
</div>

@if($errors->any())
    <div class="mb-6 p-4 rounded-xl border border-red-500/30 bg-red-950/20">
        <ul class="list-disc list-inside text-sm text-red-400 space-y-1">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.arcanas.update', $arcana->id) }}" enctype="multipart/form-data" class="space-y-6">
    @csrf @method('PUT')

    {{-- Basic Info --}}
    <div class="glass-panel p-6 rounded-2xl space-y-5">
        <h2 class="text-sm font-extrabold uppercase tracking-widest text-amber-500">Arcana Details</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-400 mb-2">Name <span class="text-red-400">*</span></label>
                <input type="text" name="name" value="{{ old('name', $arcana->name) }}" required
                    class="w-full px-4 py-2.5 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-100 focus:outline-none focus:border-amber-500 transition">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 mb-2">Tier <span class="text-red-400">*</span></label>
                <select name="tier" required class="w-full px-4 py-2.5 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-100 focus:outline-none focus:border-amber-500 transition">
                    @foreach([1,2,3] as $t)
                        <option value="{{ $t }}" @selected($arcana->tier==$t)>Tier {{ $t }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-400 mb-2">Gold per Piece <span class="text-red-400">*</span></label>
                <input type="number" name="gold_per_piece" value="{{ old('gold_per_piece', $arcana->gold_per_piece) }}" min="0" required
                    class="w-full px-4 py-2.5 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-100 focus:outline-none focus:border-amber-500 transition">
                <p class="text-2xs text-slate-600 mt-1">Gold cost for a single gem piece.</p>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 mb-2">Max Stack <span class="text-red-400">*</span></label>
                <input type="number" name="max_stack" value="{{ old('max_stack', $arcana->max_stack) }}" min="1" max="10" required
                    class="w-full px-4 py-2.5 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-100 focus:outline-none focus:border-amber-500 transition">
                <p class="text-2xs text-slate-600 mt-1">Max number of gems per arcana slot.</p>
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-400 mb-2">Description</label>
            <textarea name="description" rows="2"
                class="w-full px-4 py-2.5 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-100 focus:outline-none focus:border-amber-500 transition resize-none">{{ old('description', $arcana->description) }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-400 mb-2">Replace Icon</label>
            @if($arcana->icon)
                <div class="flex items-center gap-3 mb-2">
                    <img src="{{ $arcana->icon_url }}" alt="" class="w-10 h-10 rounded-lg border border-slate-700 object-cover">
                    <span class="text-2xs text-slate-500">Current icon</span>
                </div>
            @endif
            <input type="file" name="icon" accept="image/*"
                class="w-full px-3 py-2 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-300 file:mr-3 file:py-1 file:px-2 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-amber-500 file:text-slate-950 hover:file:bg-amber-400 focus:outline-none">
        </div>
    </div>

    {{-- Stat Bonuses --}}
    <div class="glass-panel p-6 rounded-2xl space-y-5">
        <h2 class="text-sm font-extrabold uppercase tracking-widest text-amber-500">Stat Bonuses <span class="text-slate-500 text-xs font-normal normal-case">(per gem piece)</span></h2>
        <p class="text-2xs text-slate-500">Enter the stat value for a single gem. Leave blank or 0 to omit.</p>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @php
            $bonusFields = [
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
            $currentBonuses = old('stat_bonuses', $arcana->stat_bonuses ?? []);
            @endphp
            @foreach($bonusFields as $key => $label)
            <div>
                <label class="block text-2xs font-bold text-slate-500 mb-1">{{ $label }}</label>
                <input type="number" name="stat_bonuses[{{ $key }}]"
                    value="{{ $currentBonuses[$key] ?? '' }}"
                    step="0.01" min="0"
                    placeholder="0"
                    class="w-full px-3 py-2 rounded-lg text-sm bg-slate-900 border border-slate-800 text-slate-200 focus:outline-none focus:border-amber-500 transition">
            </div>
            @endforeach
        </div>
    </div>

    <div class="flex gap-4 justify-end">
        <a href="{{ route('admin.arcanas.index') }}" class="px-6 py-3 border border-slate-700 text-slate-300 font-bold rounded-xl text-sm transition hover:border-slate-500">Cancel</a>
        <button type="submit" class="px-6 py-3 bg-amber-500 hover:bg-amber-400 text-slate-950 font-black rounded-xl text-sm shadow-lg shadow-amber-500/20 transition">Update Arcana</button>
    </div>
</form>
@endsection
