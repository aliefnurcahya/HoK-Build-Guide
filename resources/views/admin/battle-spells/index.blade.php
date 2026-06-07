@extends('layouts.admin')

@section('title', 'Battle Spells - Admin')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-100">Battle Spells</h1>
        <p class="text-sm text-slate-500">Manage all battle spells available in-game.</p>
    </div>
    <a href="{{ route('admin.battle-spells.create') }}" class="px-5 py-2.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm rounded-xl transition shadow-lg shadow-amber-500/20">+ Add Spell</a>
</div>

<div class="glass-panel rounded-2xl overflow-hidden">
    <table class="w-full">
        <thead>
            <tr class="border-b border-slate-800">
                <th class="text-left px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Spell</th>
                <th class="text-left px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Description</th>
                <th class="text-left px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Cooldown</th>
                <th class="text-right px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($battleSpells as $spell)
            <tr class="border-b border-slate-800/50 hover:bg-slate-800/20 transition">
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center shrink-0 text-xl font-black text-slate-600">
                            {{ substr($spell->name, 0, 1) }}
                        </div>
                        <p class="text-sm font-bold text-slate-200">{{ $spell->name }}</p>
                    </div>
                </td>
                <td class="px-6 py-4 text-sm text-slate-500 max-w-xs">{{ Str::limit($spell->description, 80) }}</td>
                <td class="px-6 py-4">
                    <span class="text-sm font-bold text-amber-400">{{ $spell->cooldown }}s</span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('admin.battle-spells.edit', $spell->id) }}" class="text-xs font-bold text-amber-400 hover:text-amber-300 transition">Edit</a>
                        <form method="POST" action="{{ route('admin.battle-spells.destroy', $spell->id) }}" onsubmit="return confirm('Delete this battle spell?')">
                            @csrf @method('DELETE')
                            <button class="text-xs font-bold text-red-500 hover:text-red-400 transition">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="text-center py-12 text-slate-600 text-sm">No battle spells found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4 border-t border-slate-800">{{ $battleSpells->links() }}</div>
</div>
@endsection
