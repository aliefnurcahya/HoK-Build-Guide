@extends('layouts.admin')

@section('title', 'Build Moderation - Admin')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-100">Build Moderation</h1>
        <p class="text-sm text-slate-500">Review and approve community builds.</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('admin.builds.index') }}" class="px-4 py-2 text-sm rounded-xl {{ !request('status') || request('status')==='all' ? 'bg-amber-500 text-slate-950 font-bold' : 'border border-slate-700 text-slate-400 hover:border-slate-500' }}">All</a>
        <a href="{{ route('admin.builds.index', ['status'=>'pending']) }}" class="px-4 py-2 text-sm rounded-xl {{ request('status')==='pending' ? 'bg-yellow-500 text-slate-950 font-bold' : 'border border-slate-700 text-slate-400 hover:border-slate-500' }}">Pending</a>
        <a href="{{ route('admin.builds.index', ['status'=>'published']) }}" class="px-4 py-2 text-sm rounded-xl {{ request('status')==='published' ? 'bg-emerald-500 text-slate-950 font-bold' : 'border border-slate-700 text-slate-400 hover:border-slate-500' }}">Approved</a>
    </div>
</div>

<div class="glass-panel rounded-2xl overflow-hidden">
    <table class="w-full">
        <thead>
            <tr class="border-b border-slate-800">
                <th class="text-left px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Build</th>
                <th class="text-left px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Hero</th>
                <th class="text-left px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Author</th>
                <th class="text-left px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Status</th>
                <th class="text-left px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Stats</th>
                <th class="text-right px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($builds as $build)
            <tr class="border-b border-slate-800/50 hover:bg-slate-800/20 transition">
                <td class="px-6 py-4">
                    <a href="{{ route('builds.show', $build->slug) }}" class="text-sm font-bold text-slate-200 hover:text-amber-400 transition">{{ $build->title }}</a>
                    <p class="text-2xs text-slate-600 mt-0.5">{{ ucfirst($build->playstyle) }} · {{ $build->difficulty }}</p>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg border border-slate-700 bg-slate-800 overflow-hidden shrink-0">
                            @if($build->hero->image)
                                <img src="{{ $build->hero->image_url }}" class="w-full h-full object-cover">
                            @endif
                        </div>
                        <span class="text-xs font-bold text-slate-300">{{ $build->hero->name }}</span>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <span class="text-sm text-slate-400">{{ $build->user->name }}</span>
                    <p class="text-2xs text-slate-600">{{ $build->created_at->diffForHumans() }}</p>
                </td>
                <td class="px-6 py-4">
                    <span class="text-3xs font-bold px-2 py-0.5 rounded
                        @if($build->status === 'published') bg-emerald-950/30 text-emerald-400 border border-emerald-700/30
                        @elseif($build->status === 'rejected') bg-red-950/30 text-red-400 border border-red-700/30
                        @else bg-yellow-950/30 text-yellow-400 border border-yellow-700/30 @endif">
                        {{ ucfirst($build->status) }}
                    </span>
                </td>
                <td class="px-6 py-4 text-2xs text-slate-500">
                    ❤ {{ $build->likes_count }} · 👁 {{ $build->views_count }}
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center justify-end gap-2">
                        @if($build->status !== 'published')
                            <form method="POST" action="{{ route('admin.builds.approve', $build->id) }}">
                                @csrf @method('PATCH')
                                <button class="px-3 py-1.5 text-2xs font-bold bg-emerald-950/40 border border-emerald-700/30 text-emerald-400 hover:bg-emerald-500 hover:text-white rounded-lg transition">Approve</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.builds.reject', $build->id) }}">
                                @csrf @method('PATCH')
                                <button class="px-3 py-1.5 text-2xs font-bold bg-yellow-950/40 border border-yellow-700/30 text-yellow-400 hover:bg-yellow-500 hover:text-white rounded-lg transition">Unapprove</button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('admin.builds.destroy', $build->id) }}" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE')
                            <button class="px-3 py-1.5 text-2xs font-bold bg-red-950/40 border border-red-700/30 text-red-400 hover:bg-red-500 hover:text-white rounded-lg transition">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center py-12 text-slate-600 text-sm">No builds found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4 border-t border-slate-800">{{ $builds->withQueryString()->links() }}</div>
</div>
@endsection
