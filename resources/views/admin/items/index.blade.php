@extends('layouts.admin')

@section('title', 'Manage Items - Admin')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-100">Items</h1>
        <p class="text-sm text-slate-500">Manage all in-game items.</p>
    </div>
    <a href="{{ route('admin.items.create') }}" class="px-5 py-2.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm rounded-xl transition shadow-lg shadow-amber-500/20">+ Add Item</a>
</div>

<div class="glass-panel rounded-2xl overflow-hidden">
    <div class="p-4 border-b border-slate-800">
        <form method="GET" class="flex gap-3 ajax-search-form" data-target="#search-results">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search item..." class="flex-grow px-4 py-2 text-sm rounded-xl bg-slate-950 border border-slate-800 text-slate-200 placeholder-slate-600 focus:outline-none focus:border-amber-500">
            <select name="category" class="px-3 py-2 text-sm rounded-xl bg-slate-950 border border-slate-800 text-slate-300 focus:outline-none focus:border-amber-500">
                <option value="">All Categories</option>
                @foreach(['Attack','Defense','Magic','Movement','Jungling'] as $cat)
                    <option value="{{ $cat }}" @selected(request('category')===$cat)>{{ $cat }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-sm text-slate-300 rounded-xl transition">Filter</button>
        </form>
    </div>
    <div id="search-results">
        <table class="w-full">
            <thead>
                <tr class="border-b border-slate-800">
                    <th class="text-left px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Item</th>
                    <th class="text-left px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Category</th>
                    <th class="text-left px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Gold Cost</th>
                    <th class="text-left px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Key Stats</th>
                    <th class="text-right px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                <tr class="border-b border-slate-800/50 hover:bg-slate-800/20 transition">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg border border-slate-700 bg-slate-800 overflow-hidden shrink-0">
                                <img src="{{ $item->icon_url }}" alt="{{ $item->name }}" class="w-full h-full object-cover" onerror="this.style.display='none'">
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-200">{{ $item->name }}</p>
                                <p class="text-2xs text-slate-600 truncate max-w-[200px]">{{ Str::limit($item->passive_description, 50) }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-400">{{ $item->category }}</td>
                    <td class="px-6 py-4 text-sm text-amber-400 font-bold">{{ number_format($item->gold_cost) }}g</td>
                    <td class="px-6 py-4">
                        <div class="flex flex-wrap gap-1">
                            @foreach(array_slice($item->stats ?? [], 0, 3) as $stat => $val)
                                <span class="text-3xs bg-slate-800 text-slate-400 px-1.5 py-0.5 rounded">+{{ $val }} {{ str_replace('_',' ', $stat) }}</span>
                            @endforeach
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('admin.items.edit', $item->id) }}" class="text-xs font-bold text-amber-400 hover:text-amber-300">Edit</a>
                            <form method="POST" action="{{ route('admin.items.destroy', $item->id) }}" onsubmit="return confirm('Delete item?')">
                                @csrf @method('DELETE')
                                <button class="text-xs font-bold text-red-500 hover:text-red-400">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-12 text-slate-600 text-sm">No items found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4 border-t border-slate-800">{{ $items->withQueryString()->links() }}</div>
    </div>
</div>
@endsection
