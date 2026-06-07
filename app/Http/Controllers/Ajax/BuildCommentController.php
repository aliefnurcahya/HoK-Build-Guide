<?php

namespace App\Http\Controllers\Ajax;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCommentRequest;
use App\Models\Build;
use App\Models\BuildComment;
use Illuminate\Http\Request;

class BuildCommentController extends Controller
{
    public function index($buildId)
    {
        // Load top-level comments (parent_id is null) with replies and authors
        $comments = BuildComment::where('build_id', $buildId)
            ->whereNull('parent_id')
            ->with(['user', 'replies.user'])
            ->latest()
            ->get();

        return response()->json($comments->map(fn($comment) => $this->formatComment($comment)));
    }

    public function store(StoreCommentRequest $request, $buildId)
    {
        $build = Build::findOrFail($buildId);

        $comment = BuildComment::create([
            'user_id' => auth()->id(),
            'build_id' => $buildId,
            'parent_id' => $request->parent_id,
            'content' => $request->content,
        ]);

        return response()->json($this->formatComment($comment->load(['user', 'replies.user'])));
    }

    private function formatComment($comment)
    {
        return [
            'id' => $comment->id,
            'user_id' => $comment->user_id,
            'build_id' => $comment->build_id,
            'parent_id' => $comment->parent_id,
            'content' => $comment->content,
            'created_at' => $comment->created_at->diffForHumans(),
            'user' => [
                'name' => $comment->user->name,
                'username' => $comment->user->username,
                'avatar_url' => $comment->user->avatar_url,
            ],
            'replies' => $comment->replies ? $comment->replies->map(fn($reply) => $this->formatComment($reply)) : [],
        ];
    }
}
