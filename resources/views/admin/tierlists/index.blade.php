@extends('layouts.admin')

@section('title', 'Manage Tier Lists - Admin')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-100">Tier Lists</h1>
        <p class="text-sm text-slate-500">Create and manage official meta tier lists.</p>
    </div>
    <a href="{{ route('admin.tierlists.create') }}" class="px-5 py-2.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm rounded-xl transition shadow-lg shadow-amber-500/20">+ Create Tier List</a>
</div>

<div class="glass-panel rounded-2xl overflow-hidden">
    <table class="w-full">
        <thead>
            <tr class="border-b border-slate-800">
                <th class="text-left px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Title</th>
                <th class="text-left px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Patch</th>
                <th class="text-left px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Status</th>
                <th class="text-left px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Heroes</th>
                <th class="text-right px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tierlists as $tl)
            <tr class="border-b border-slate-800/50 hover:bg-slate-800/20 transition">
                <td class="px-6 py-4">
                    <p class="text-sm font-bold text-slate-200">{{ $tl->title }}</p>
                    <p class="text-2xs text-slate-600">{{ Str::limit($tl->description, 60) }}</p>
                </td>
                <td class="px-6 py-4 text-sm text-amber-400 font-bold">{{ $tl->patch_version }}</td>
                <td class="px-6 py-4">
                    <span class="text-3xs font-bold px-2 py-0.5 rounded {{ $tl->is_published ? 'bg-emerald-950/30 text-emerald-400 border border-emerald-700/30' : 'bg-slate-800 text-slate-500' }}">
                        {{ $tl->is_published ? 'Published' : 'Draft' }}
                    </span>
                </td>
                <td class="px-6 py-4 text-sm text-slate-400">{{ $tl->tierListEntries->count() }}</td>
                <td class="px-6 py-4">
                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('admin.tierlists.edit', $tl->id) }}" class="text-xs font-bold text-amber-400 hover:text-amber-300">Edit &amp; Arrange</a>
                        <form method="POST" action="{{ route('admin.tierlists.destroy', $tl->id) }}" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE')
                            <button class="text-xs font-bold text-red-500 hover:text-red-400">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center py-12 text-slate-600 text-sm">No tier lists found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4 border-t border-slate-800">{{ $tierlists->links() }}</div>
</div>
@endsection
