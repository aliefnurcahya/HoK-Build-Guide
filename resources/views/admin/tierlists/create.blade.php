@extends('layouts.admin')

@section('title', 'Create Tier List - Admin')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <h1 class="text-2xl font-extrabold text-slate-100">Create New Tier List</h1>
    <a href="{{ route('admin.tierlists.index') }}" class="text-sm text-slate-400 hover:text-amber-400">&larr; Back</a>
</div>

@if($errors->any())
    <div class="mb-6 p-4 rounded-xl border border-red-500/30 bg-red-950/20">
        <ul class="list-disc list-inside text-sm text-red-400 space-y-1">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.tierlists.store') }}" class="space-y-6">
    @csrf
    <div class="glass-panel p-6 rounded-2xl space-y-5">
        <h2 class="text-sm font-extrabold uppercase tracking-widest text-amber-500">Tier List Info</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-400 mb-2">Title <span class="text-red-400">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}" required placeholder="e.g. Season 1 Meta Tier List" class="w-full px-4 py-2.5 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-100 placeholder-slate-600 focus:outline-none focus:border-amber-500 transition">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 mb-2">Patch Version <span class="text-red-400">*</span></label>
                <input type="text" name="patch_version" value="{{ old('patch_version') }}" required placeholder="e.g. 1.5.10" class="w-full px-4 py-2.5 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-100 placeholder-slate-600 focus:outline-none focus:border-amber-500 transition">
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-400 mb-2">Description</label>
            <textarea name="description" rows="3" class="w-full px-4 py-2.5 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-100 focus:outline-none focus:border-amber-500 transition resize-none">{{ old('description') }}</textarea>
        </div>
        <div class="flex items-center gap-3">
            <input type="checkbox" name="is_published" id="is_published" value="1" {{ old('is_published') ? 'checked' : '' }} class="w-4 h-4 rounded border-slate-700 bg-slate-900 text-amber-500 focus:ring-amber-500">
            <label for="is_published" class="text-sm font-bold text-slate-300">Publish immediately</label>
        </div>
    </div>
    <div class="flex gap-4 justify-end">
        <a href="{{ route('admin.tierlists.index') }}" class="px-6 py-3 border border-slate-700 text-slate-300 font-bold rounded-xl text-sm transition hover:border-slate-500">Cancel</a>
        <button type="submit" class="px-6 py-3 bg-amber-500 hover:bg-amber-400 text-slate-950 font-black rounded-xl text-sm shadow-lg shadow-amber-500/20 transition">Create & Arrange Heroes</button>
    </div>
</form>
@endsection
