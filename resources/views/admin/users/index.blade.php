@extends('layouts.admin')

@section('title', 'Manage Users - Admin')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-100">Users</h1>
        <p class="text-sm text-slate-500">Manage user accounts and roles.</p>
    </div>
</div>

<div class="glass-panel rounded-2xl overflow-hidden">
    <div class="p-4 border-b border-slate-800">
        <form method="GET" class="flex gap-3 ajax-search-form" data-target="#search-results">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or email..." class="flex-grow px-4 py-2 text-sm rounded-xl bg-slate-950 border border-slate-800 text-slate-200 placeholder-slate-600 focus:outline-none focus:border-amber-500">
            <select name="role" class="px-3 py-2 text-sm rounded-xl bg-slate-950 border border-slate-800 text-slate-300 focus:outline-none focus:border-amber-500">
                <option value="">All Roles</option>
                @foreach(['admin','editor','user'] as $r)
                    <option value="{{ $r }}" @selected(request('role')===$r)>{{ ucfirst($r) }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-sm text-slate-300 rounded-xl transition">Filter</button>
        </form>
    </div>
    <div id="search-results">
        <table class="w-full">
            <thead>
                <tr class="border-b border-slate-800">
                    <th class="text-left px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">User</th>
                    <th class="text-left px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Role</th>
                    <th class="text-left px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Builds</th>
                    <th class="text-left px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Joined</th>
                    <th class="text-right px-6 py-3 text-2xs font-extrabold uppercase tracking-widest text-slate-500">Change Role</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr class="border-b border-slate-800/50 hover:bg-slate-800/20 transition">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <img src="{{ $user->avatar_url }}" class="w-9 h-9 rounded-full border border-slate-700">
                            <div>
                                <p class="text-sm font-bold text-slate-200">{{ $user->name }}</p>
                                <p class="text-2xs text-slate-600">{{ $user->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-wrap gap-1">
                            @foreach($user->getRoleNames() as $role)
                                <span class="text-3xs font-bold px-2 py-0.5 rounded
                                    @if($role==='admin') bg-red-950/30 text-red-400 border border-red-700/30
                                    @elseif($role==='editor') bg-purple-950/30 text-purple-400 border border-purple-700/30
                                    @else bg-slate-800 text-slate-400 @endif">
                                    {{ ucfirst($role) }}
                                </span>
                            @endforeach
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-400">{{ $user->builds_count ?? 0 }}</td>
                    <td class="px-6 py-4 text-sm text-slate-500">{{ $user->created_at->format('d M Y') }}</td>
                    <td class="px-6 py-4">
                        <form method="POST" action="{{ route('admin.users.update-role', $user->id) }}" class="flex items-center justify-end gap-2">
                            @csrf @method('PATCH')
                            <select name="role" class="px-2 py-1 text-xs rounded-lg bg-slate-950 border border-slate-800 text-slate-300 focus:outline-none focus:border-amber-500">
                                @foreach(['user','editor','admin'] as $r)
                                    <option value="{{ $r }}" @selected($user->hasRole($r))>{{ ucfirst($r) }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="px-3 py-1 text-xs font-bold bg-amber-500/10 border border-amber-500/30 text-amber-400 hover:bg-amber-500 hover:text-slate-950 rounded-lg transition">Update</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-12 text-slate-600 text-sm">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4 border-t border-slate-800">{{ $users->withQueryString()->links() }}</div>
    </div>
</div>
@endsection
