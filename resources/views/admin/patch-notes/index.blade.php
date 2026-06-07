@extends('layouts.admin')

@section('title', 'Manage Patch Notes - Admin')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-100">Patch Notes</h1>
        <p class="text-sm text-slate-500">Manage all patch notes and changelogs.</p>
    </div>
    <a href="{{ route('admin.patch-notes.create') }}" class="px-5 py-2.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm rounded-xl transition shadow-lg shadow-amber-500/20">+ New Patch Note</a>
</div>

<div class="glass-panel rounded-2xl overflow-hidden">
    <table class="w-full">
        <thead>
            <tr class="border-b border-slate-800">
                <th class="text-left px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Title</th>
                <th class="text-left px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Version</th>
                <th class="text-left px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Released</th>
                <th class="text-left px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Changes</th>
                <th class="text-right px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($patchNotes as $patch)
            <tr class="border-b border-slate-800/50 hover:bg-slate-800/20 transition">
                <td class="px-6 py-4">
                    <a href="{{ route('patch-notes.show', $patch->id) }}" class="text-sm font-bold text-slate-200 hover:text-amber-400 transition">{{ $patch->title }}</a>
                </td>
                <td class="px-6 py-4">
                    <span class="text-3xs font-bold px-2 py-0.5 rounded border border-cyan-700/30 bg-cyan-950/30 text-cyan-400">v{{ $patch->patch_version }}</span>
                </td>
                <td class="px-6 py-4 text-sm text-slate-400">{{ $patch->released_at->format('d M Y') }}</td>
                <td class="px-6 py-4 text-sm text-slate-400">{{ $patch->patchNoteChanges->count() }}</td>
                <td class="px-6 py-4">
                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('admin.patch-notes.edit', $patch->id) }}" class="text-xs font-bold text-amber-400 hover:text-amber-300">Edit</a>
                        <form method="POST" action="{{ route('admin.patch-notes.destroy', $patch->id) }}" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE')
                            <button class="text-xs font-bold text-red-500 hover:text-red-400">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center py-12 text-slate-600 text-sm">No patch notes found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4 border-t border-slate-800">{{ $patchNotes->links() }}</div>
</div>
@endsection
