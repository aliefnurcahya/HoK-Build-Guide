@extends('layouts.admin')

@section('title', 'Edit Patch Note - Admin')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <h1 class="text-2xl font-extrabold text-slate-100">Edit: {{ $patchNote->title }}</h1>
    <a href="{{ route('admin.patch-notes.index') }}" class="text-sm text-slate-400 hover:text-amber-400">&larr; Back</a>
</div>

@if($errors->any())
    <div class="mb-6 p-4 rounded-xl border border-red-500/30 bg-red-950/20">
        <ul class="list-disc list-inside text-sm text-red-400 space-y-1">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.patch-notes.update', $patchNote->id) }}" class="space-y-6"
    x-data="{
        heroes: {{ json_encode($heroes->map(fn($h) => ['id' => $h->id, 'name' => $h->name])) }},
        items: {{ json_encode($items->map(fn($i) => ['id' => $i->id, 'name' => $i->name])) }},
        changes: {{ json_encode(
            old('changes', $patchNote->patchNoteChanges->isEmpty() 
                ? [['changeable_type' => '', 'changeable_id' => '', 'change_type' => 'buff', 'description' => '']] 
                : $patchNote->patchNoteChanges->map(fn($c) => [
                    'changeable_type' => $c->changeable_type,
                    'changeable_id' => $c->changeable_id,
                    'change_type' => $c->change_type,
                    'description' => $c->description
                ])->toArray()
            )
        )}},
        addChange() { this.changes.push({ changeable_type: '', changeable_id: '', change_type: 'buff', description: '' }); },
        removeChange(idx) { this.changes.splice(idx, 1); }
    }">
    @csrf @method('PUT')

    <div class="glass-panel p-6 rounded-2xl space-y-5">
        <h2 class="text-sm font-extrabold uppercase tracking-widest text-amber-500">Patch Info</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-400 mb-2">Patch Version</label>
                <input type="text" name="patch_version" value="{{ old('patch_version', $patchNote->patch_version) }}" required class="w-full px-4 py-2.5 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-100 focus:outline-none focus:border-amber-500 transition">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-slate-400 mb-2">Title</label>
                <input type="text" name="title" value="{{ old('title', $patchNote->title) }}" required class="w-full px-4 py-2.5 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-100 focus:outline-none focus:border-amber-500 transition">
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-400 mb-2">Release Date</label>
            <input type="date" name="released_at" value="{{ old('released_at', $patchNote->released_at->format('Y-m-d')) }}" required class="w-full md:w-64 px-4 py-2.5 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-100 focus:outline-none focus:border-amber-500 transition">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-400 mb-2">Content</label>
            <textarea name="content" rows="8" class="w-full px-4 py-2.5 rounded-xl text-sm bg-slate-950 border border-slate-800 text-slate-100 focus:outline-none focus:border-amber-500 transition resize-none">{{ old('content', $patchNote->content) }}</textarea>
        </div>
    </div>

    <!-- Individual Changes -->
    <div class="glass-panel p-6 rounded-2xl space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-sm font-extrabold uppercase tracking-widest text-amber-500">Individual Changes</h2>
            <button type="button" @click="addChange()" class="text-xs font-bold text-cyan-400 hover:text-cyan-300 transition">+ Add Change</button>
        </div>

        <div class="space-y-4">
            <template x-for="(change, idx) in changes" :key="idx">
                <div class="grid grid-cols-1 md:grid-cols-5 gap-3 items-end p-4 rounded-xl bg-slate-900/50 border border-slate-800">
                    <div>
                        <label class="block text-2xs font-bold text-slate-500 mb-1">Target Type</label>
                        <select :name="`changes[${idx}][changeable_type]`" x-model="change.changeable_type" @change="change.changeable_id = ''"
                            class="w-full px-3 py-2 rounded-lg text-xs bg-slate-950 border border-slate-800 text-slate-300 focus:outline-none focus:border-amber-500 transition">
                            <option value="">Select Type</option>
                            <option value="hero">Hero</option>
                            <option value="item">Item</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-2xs font-bold text-slate-500 mb-1">Target Name</label>
                        <select :name="`changes[${idx}][changeable_id]`" x-model="change.changeable_id"
                            class="w-full px-3 py-2 rounded-lg text-xs bg-slate-950 border border-slate-800 text-slate-300 focus:outline-none focus:border-amber-500 transition"
                            :disabled="!change.changeable_type">
                            <option value="">Select Target</option>
                            <template x-for="opt in (change.changeable_type === 'hero' ? heroes : (change.changeable_type === 'item' ? items : []))" :key="opt.id">
                                <option :value="opt.id" x-text="opt.name" :selected="change.changeable_id == opt.id"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="block text-2xs font-bold text-slate-500 mb-1">Change Type</label>
                        <select :name="`changes[${idx}][change_type]`" x-model="change.change_type"
                            class="w-full px-3 py-2 rounded-lg text-xs bg-slate-950 border border-slate-800 text-slate-300 focus:outline-none focus:border-amber-500 transition">
                            <option value="buff">Buff</option>
                            <option value="nerf">Nerf</option>
                            <option value="rework">Rework</option>
                            <option value="new">New</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="md:col-span-2 flex gap-2 items-end">
                        <div class="flex-grow">
                            <label class="block text-2xs font-bold text-slate-500 mb-1">Description</label>
                            <input :name="`changes[${idx}][description]`" x-model="change.description"
                                type="text" placeholder="Describe the change..."
                                class="w-full px-3 py-2 rounded-lg text-xs bg-slate-950 border border-slate-800 text-slate-200 placeholder-slate-600 focus:outline-none focus:border-amber-500 transition">
                        </div>
                        <button type="button" @click="removeChange(idx)" x-show="changes.length > 1" class="px-2 py-2 mb-0.5 text-red-500 hover:text-red-400 text-xl transition">&times;</button>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <div class="flex gap-4 justify-end">
        <a href="{{ route('admin.patch-notes.index') }}" class="px-6 py-3 border border-slate-700 text-slate-300 font-bold rounded-xl text-sm transition hover:border-slate-500">Cancel</a>
        <button type="submit" class="px-6 py-3 bg-amber-500 hover:bg-amber-400 text-slate-950 font-black rounded-xl text-sm shadow-lg shadow-amber-500/20 transition">Update Patch Note</button>
    </div>
</form>
@endsection
