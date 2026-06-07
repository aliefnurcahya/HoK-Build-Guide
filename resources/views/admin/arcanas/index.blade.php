@extends('layouts.admin')

@section('title', 'Manage Arcanas - Admin')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-100">Arcanas</h1>
        <p class="text-sm text-slate-500">Manage all arcana gems.</p>
    </div>
    <a href="{{ route('admin.arcanas.create') }}" class="px-5 py-2.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm rounded-xl transition shadow-lg shadow-amber-500/20">+ Add Arcana</a>
</div>

<div class="glass-panel rounded-2xl overflow-hidden">
    <div class="p-4 border-b border-slate-800">
        <form method="GET" class="flex gap-3 ajax-search-form" data-target="#search-results">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search arcana..." class="flex-grow px-4 py-2 text-sm rounded-xl bg-slate-950 border border-slate-800 text-slate-200 placeholder-slate-600 focus:outline-none focus:border-amber-500">
            <select name="tier" class="px-3 py-2 text-sm rounded-xl bg-slate-950 border border-slate-800 text-slate-300 focus:outline-none focus:border-amber-500">
                <option value="">All Tiers</option>
                @foreach([1,2,3] as $t)
                    <option value="{{ $t }}" @selected(request('tier')==$t)>Tier {{ $t }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-sm text-slate-300 rounded-xl transition">Filter</button>
        </form>
    </div>
    <div id="search-results">
        <table class="w-full">
            <thead>
                <tr class="border-b border-slate-800">
                    <th class="text-left px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Arcana</th>
                    <th class="text-left px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Tier</th>
                    <th class="text-left px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Stats</th>
                    <th class="text-right px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($arcanas as $arcana)
                <tr class="border-b border-slate-800/50 hover:bg-slate-800/20 transition">
                    <td class="px-6 py-4">
                        <p class="text-sm font-bold text-slate-200">{{ $arcana->name }}</p>
                        <p class="text-2xs text-slate-600">{{ Str::limit($arcana->description, 60) }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-3xs font-bold px-2 py-0.5 rounded bg-blue-950/30 text-blue-400 border border-blue-700/30">Tier {{ $arcana->tier }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-wrap gap-1">
                            @foreach($arcana->stat_bonuses ?? [] as $stat => $val)
                                <span class="text-3xs bg-slate-800 text-slate-400 px-1.5 py-0.5 rounded">+{{ $val }} {{ str_replace('_',' ', $stat) }}</span>
                            @endforeach
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('admin.arcanas.edit', $arcana->id) }}" class="text-xs font-bold text-amber-400 hover:text-amber-300">Edit</a>
                            <form method="POST" action="{{ route('admin.arcanas.destroy', $arcana->id) }}" onsubmit="return confirm('Delete arcana?')">
                                @csrf @method('DELETE')
                                <button class="text-xs font-bold text-red-500 hover:text-red-400">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center py-12 text-slate-600 text-sm">No arcanas found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4 border-t border-slate-800">{{ $arcanas->withQueryString()->links() }}</div>
    </div>
</div>
@endsection
