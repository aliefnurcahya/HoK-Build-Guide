@extends('layouts.admin')

@section('title', 'Admin Dashboard - HOK Build Guide')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-6 gap-4 mb-8">
    @foreach([
        ['label'=>'Heroes','value'=>$stats['heroes'],'color'=>'text-amber-400','icon'=>'⚔️','link'=>route('admin.heroes.index')],
        ['label'=>'Builds','value'=>$stats['builds'],'color'=>'text-cyan-400','icon'=>'📋','link'=>route('admin.builds.index')],
        ['label'=>'Pending','value'=>$stats['pending_builds'],'color'=>'text-yellow-400','icon'=>'⏳','link'=>route('admin.builds.index')],
        ['label'=>'Users','value'=>$stats['users'],'color'=>'text-purple-400','icon'=>'👤','link'=>route('admin.users.index')],
        ['label'=>'Items','value'=>$stats['items'],'color'=>'text-emerald-400','icon'=>'🗡️','link'=>route('admin.items.index')],
        ['label'=>'Arcanas','value'=>$stats['arcanas'],'color'=>'text-blue-400','icon'=>'💎','link'=>route('admin.arcanas.index')],
    ] as $stat)
    <a href="{{ $stat['link'] }}" class="glass-panel p-4 rounded-xl hover:border-amber-500/30 transition group">
        <div class="text-xl mb-2">{{ $stat['icon'] }}</div>
        <div class="text-2xl font-black {{ $stat['color'] }}">{{ number_format($stat['value']) }}</div>
        <div class="text-2xs text-slate-600 mt-1 group-hover:text-slate-400 transition">{{ $stat['label'] }}</div>
    </a>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    <!-- Pending Builds -->
    <div class="glass-panel rounded-2xl overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-800">
            <h2 class="font-extrabold text-slate-200">Pending Build Approvals</h2>
            <span class="text-2xs font-bold px-2 py-0.5 rounded-full bg-yellow-500/10 border border-yellow-500/30 text-yellow-400">{{ $pendingBuilds->count() }} pending</span>
        </div>
        @forelse($pendingBuilds as $build)
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-800/50 hover:bg-slate-800/30 transition">
            <div>
                <p class="text-sm font-bold text-slate-200">{{ $build->title }}</p>
                <p class="text-2xs text-slate-500">{{ $build->hero->name }} · by {{ $build->user->name }}</p>
            </div>
            <div class="flex gap-2">
                <form method="POST" action="{{ route('admin.builds.approve', $build->id) }}">
                    @csrf @method('PATCH')
                    <button class="px-3 py-1.5 text-2xs font-bold bg-emerald-950/40 border border-emerald-700/30 text-emerald-400 hover:bg-emerald-500 hover:text-white rounded-lg transition">Approve</button>
                </form>
                <form method="POST" action="{{ route('admin.builds.destroy', $build->id) }}" onsubmit="return confirm('Reject & delete?')">
                    @csrf @method('DELETE')
                    <button class="px-3 py-1.5 text-2xs font-bold bg-red-950/40 border border-red-700/30 text-red-400 hover:bg-red-500 hover:text-white rounded-lg transition">Reject</button>
                </form>
            </div>
        </div>
        @empty
        <div class="px-6 py-10 text-center text-slate-600 text-sm">No pending builds. 🎉</div>
        @endforelse
    </div>

    <!-- Recent Users -->
    <div class="glass-panel rounded-2xl overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-800">
            <h2 class="font-extrabold text-slate-200">Recent Users</h2>
            <a href="{{ route('admin.users.index') }}" class="text-2xs font-bold text-amber-500 hover:text-amber-400">View All &rarr;</a>
        </div>
        @foreach($recentUsers as $user)
        <div class="flex items-center gap-4 px-6 py-4 border-b border-slate-800/50 hover:bg-slate-800/30 transition">
            <img src="{{ $user->avatar_url }}" class="w-8 h-8 rounded-full border border-slate-700">
            <div class="flex-grow">
                <p class="text-sm font-bold text-slate-200">{{ $user->name }}</p>
                <p class="text-2xs text-slate-600">{{ $user->email }}</p>
            </div>
            <div class="flex gap-1">
                @foreach($user->getRoleNames() as $role)
                <span class="text-3xs font-bold px-1.5 py-0.5 rounded bg-amber-500/10 text-amber-400 border border-amber-500/20">{{ $role }}</span>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
