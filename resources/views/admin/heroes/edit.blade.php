@extends('layouts.admin')

@section('title', 'Edit ' . $hero->name . ' - Admin')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-100">Edit Hero: {{ $hero->name }}</h1>
        <p class="text-sm text-slate-500">Update hero information and stats.</p>
    </div>
    <a href="{{ route('admin.heroes.index') }}" class="text-sm text-slate-400 hover:text-amber-400">&larr; Back</a>
</div>

@if($errors->any())
    <div class="mb-6 p-4 rounded-xl border border-red-500/30 bg-red-950/20">
        <ul class="list-disc list-inside text-sm text-red-400 space-y-1">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.heroes.update', $hero->id) }}" enctype="multipart/form-data" class="space-y-6">
    @csrf @method('PUT')

    <div class="glass-panel p-6 rounded-2xl space-y-5">
        <h2 class="text-sm font-extrabold uppercase tracking-widest text-amber-500">Basic Info</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-400 mb-2">Name</label>
                <input type="text" name="name" value="{{ old('name', $hero->name) }}" required class="w-full px-4 py-2.5 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-100 focus:outline-none focus:border-amber-500 transition">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 mb-2">Slug</label>
                <input type="text" name="slug" value="{{ old('slug', $hero->slug) }}" required class="w-full px-4 py-2.5 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-100 focus:outline-none focus:border-amber-500 transition">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-400 mb-2">Role</label>
                <select name="role" required class="w-full px-4 py-2.5 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-100 focus:outline-none focus:border-amber-500 transition">
                    @foreach(['Tank','Fighter','Assassin','Mage','Marksman','Support'] as $r)
                        <option value="{{ $r }}" @selected($hero->role===$r)>{{ $r }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 mb-2">Difficulty</label>
                <select name="difficulty" required class="w-full px-4 py-2.5 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-100 focus:outline-none focus:border-amber-500 transition">
                    @foreach(['Easy','Medium','Hard'] as $d)
                        <option value="{{ $d }}" @selected($hero->difficulty===$d)>{{ $d }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 mb-2">Specialty</label>
                <input type="text" name="specialty" value="{{ old('specialty', $hero->specialty) }}" class="w-full px-4 py-2.5 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-100 focus:outline-none focus:border-amber-500 transition">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-400 mb-2">Lore</label>
            <textarea name="lore" rows="4" class="w-full px-4 py-2.5 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-100 focus:outline-none focus:border-amber-500 transition resize-none">{{ old('lore', $hero->lore) }}</textarea>
        </div>

        <div class="flex items-start gap-6">
            @if($hero->image)
            <div class="shrink-0">
                <label class="block text-xs font-bold text-slate-400 mb-2">Current Image</label>
                <img src="{{ $hero->image_url }}" class="w-24 h-24 rounded-xl border border-slate-700 object-cover">
            </div>
            @endif
            <div class="flex-grow">
                <label class="block text-xs font-bold text-slate-400 mb-2">Replace Image</label>
                <input type="file" name="image" accept="image/*" class="w-full px-4 py-2.5 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-300 file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-amber-500 file:text-slate-950 hover:file:bg-amber-400 focus:outline-none">
            </div>
        </div>
    </div>

    <div class="glass-panel p-6 rounded-2xl space-y-5">
        <h2 class="text-sm font-extrabold uppercase tracking-widest text-amber-500">Base Stats</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach(['base_hp'=>'HP','base_mana'=>'Mana','base_attack'=>'Attack','base_defense'=>'Defense','base_magic_defense'=>'Magic Defense','base_attack_speed'=>'Attack Speed','base_move_speed'=>'Move Speed'] as $field => $label)
            <div>
                <label class="block text-xs font-bold text-slate-400 mb-2">{{ $label }}</label>
                <input type="number" name="{{ $field }}" value="{{ old($field, $hero->$field) }}" step="0.01"
                    class="w-full px-3 py-2 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-100 focus:outline-none focus:border-amber-500 transition">
            </div>
            @endforeach
        </div>
    </div>

    {{-- Visibility --}}
    <div class="glass-panel p-6 rounded-2xl">
        <h2 class="text-sm font-extrabold uppercase tracking-widest text-amber-500 mb-4">Visibility</h2>
        <label class="flex items-center gap-3 cursor-pointer group">
            <div class="relative">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" id="is_active" value="1"
                    class="sr-only peer" {{ old('is_active', $hero->is_active) ? 'checked' : '' }}>
                <div class="w-11 h-6 bg-slate-700 peer-checked:bg-amber-500 rounded-full transition-colors duration-200"></div>
                <div class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow transition-transform duration-200 peer-checked:translate-x-5"></div>
            </div>
            <div>
                <span class="text-sm font-bold text-slate-200">Active (Visible to public)</span>
                <p class="text-xs text-slate-500 mt-0.5">Uncheck to hide this hero from the public heroes list.</p>
            </div>
        </label>
    </div>

    <div class="flex gap-4 justify-end">
        <a href="{{ route('admin.heroes.index') }}" class="px-6 py-3 border border-slate-700 text-slate-300 font-bold rounded-xl text-sm transition hover:border-slate-500">Cancel</a>
        <button type="submit" class="px-6 py-3 bg-amber-500 hover:bg-amber-400 text-slate-950 font-black rounded-xl text-sm shadow-lg shadow-amber-500/20 transition">Update Hero</button>
    </div>
</form>
@endsection
