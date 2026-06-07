@props(['comment'])

<div class="glass-panel p-4 rounded-xl border border-slate-800 space-y-3">
    <div class="flex justify-between items-start">
        <div class="flex items-center space-x-3">
            <img class="h-8 w-8 rounded-full border border-slate-700 object-cover" src="{{ $comment->user->avatar_url }}" alt="{{ $comment->user->name }}">
            <div>
                <h5 class="font-bold text-sm text-slate-200">{{ $comment->user->name }}</h5>
                <span class="text-3xs text-slate-500">{{ $comment->created_at->diffForHumans() }}</span>
            </div>
        </div>
    </div>
    <p class="text-xs text-slate-400 leading-relaxed pl-11">
        {{ $comment->content }}
    </p>
</div>
