@extends('layouts.admin')

@section('title', 'Manage Heroes - Admin')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-100">Heroes</h1>
        <p class="text-sm text-slate-500">Manage all heroes in the game.</p>
    </div>
    <a href="{{ route('admin.heroes.create') }}" class="px-5 py-2.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm rounded-xl transition shadow-lg shadow-amber-500/20">
        + Add Hero
    </a>
</div>

<div class="glass-panel rounded-2xl overflow-hidden">
    <div class="p-4 border-b border-slate-800">
        <form method="GET" class="flex gap-3 ajax-search-form" data-target="#search-results">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search hero..." class="flex-grow px-4 py-2 text-sm rounded-xl bg-slate-950 border border-slate-800 text-slate-200 placeholder-slate-600 focus:outline-none focus:border-amber-500">
            <select name="role" class="px-3 py-2 text-sm rounded-xl bg-slate-950 border border-slate-800 text-slate-300 focus:outline-none focus:border-amber-500">
                <option value="">All Roles</option>
                @foreach(['Tank','Fighter','Assassin','Mage','Marksman','Support'] as $role)
                    <option value="{{ $role }}" @selected(request('role')===$role)>{{ $role }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-sm text-slate-300 rounded-xl transition">Filter</button>
        </form>
    </div>
    <div id="search-results">
        <table class="w-full">
            <thead>
                <tr class="border-b border-slate-800">
                    <th class="text-left px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Hero</th>
                    <th class="text-left px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Role</th>
                    <th class="text-left px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Difficulty</th>
                    <th class="text-left px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Builds</th>
                    <th class="text-right px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($heroes as $hero)
                <tr class="border-b border-slate-800/50 hover:bg-slate-800/20 transition">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg border border-slate-700 bg-slate-800 overflow-hidden shrink-0">
                                @if($hero->image)
                                    <img src="{{ $hero->image_url }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-600 font-black">{{ substr($hero->name,0,1) }}</div>
                                @endif
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-200">{{ $hero->name }}</p>
                                <p class="text-2xs text-slate-600">{{ $hero->specialty }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-400">{{ $hero->role }}</td>
                    <td class="px-6 py-4">
                        <span class="text-3xs font-bold px-2 py-0.5 rounded
                            @if($hero->difficulty==='Easy') bg-emerald-950/30 text-emerald-400
                            @elseif($hero->difficulty==='Medium') bg-amber-950/30 text-amber-400
                            @else bg-red-950/30 text-red-400 @endif">
                            {{ $hero->difficulty }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-400">{{ $hero->builds_count ?? 0 }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('admin.heroes.edit', $hero->id) }}" class="text-xs font-bold text-amber-400 hover:text-amber-300 transition">Edit</a>
                            <form method="POST" action="{{ route('admin.heroes.destroy', $hero->id) }}" onsubmit="return confirm('Delete hero?')">
                                @csrf @method('DELETE')
                                <button class="text-xs font-bold text-red-500 hover:text-red-400 transition">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-12 text-slate-600 text-sm">No heroes found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4 border-t border-slate-800">{{ $heroes->withQueryString()->links() }}</div>
    </div>
</div>
@endsection
