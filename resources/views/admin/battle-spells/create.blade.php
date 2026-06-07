@extends('layouts.admin')

@section('title', 'Add Battle Spell - Admin')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <h1 class="text-2xl font-extrabold text-slate-100">Add New Battle Spell</h1>
    <a href="{{ route('admin.battle-spells.index') }}" class="text-sm text-slate-400 hover:text-amber-400">&larr; Back</a>
</div>

@if($errors->any())
    <div class="mb-6 p-4 rounded-xl border border-red-500/30 bg-red-950/20">
        <ul class="list-disc list-inside text-sm text-red-400 space-y-1">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.battle-spells.store') }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    <div class="glass-panel p-6 rounded-2xl space-y-5">
        <h2 class="text-sm font-extrabold uppercase tracking-widest text-amber-500">Spell Details</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-400 mb-2">Name <span class="text-red-400">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-2.5 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-100 placeholder-slate-600 focus:outline-none focus:border-amber-500 transition">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 mb-2">Cooldown (seconds) <span class="text-red-400">*</span></label>
                <input type="number" name="cooldown" value="{{ old('cooldown', 90) }}" required min="0" class="w-full px-4 py-2.5 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-100 focus:outline-none focus:border-amber-500 transition">
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-400 mb-2">Description <span class="text-red-400">*</span></label>
            <textarea name="description" rows="3" required placeholder="Describe the spell's effect..." class="w-full px-4 py-2.5 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-100 placeholder-slate-600 focus:outline-none focus:border-amber-500 transition resize-none">{{ old('description') }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-400 mb-2">Icon</label>
            <input type="file" name="icon" accept="image/*" class="w-full px-4 py-2.5 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-300 file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-amber-500 file:text-slate-950 hover:file:bg-amber-400 focus:outline-none">
        </div>
    </div>
    <div class="flex gap-4 justify-end">
        <a href="{{ route('admin.battle-spells.index') }}" class="px-6 py-3 border border-slate-700 text-slate-300 font-bold rounded-xl text-sm transition hover:border-slate-500">Cancel</a>
        <button type="submit" class="px-6 py-3 bg-amber-500 hover:bg-amber-400 text-slate-950 font-black rounded-xl text-sm shadow-lg shadow-amber-500/20 transition">Save Spell</button>
    </div>
</form>
@endsection
