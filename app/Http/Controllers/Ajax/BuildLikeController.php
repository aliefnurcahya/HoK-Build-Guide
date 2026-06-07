<?php

namespace App\Http\Controllers\Ajax;

use App\Http\Controllers\Controller;
use App\Models\Build;
use App\Models\BuildLike;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BuildLikeController extends Controller
{
    public function toggleLike($buildId)
    {
        $build = Build::findOrFail($buildId);
        $user = Auth::user();

        $existingLike = BuildLike::where('user_id', $user->id)
            ->where('build_id', $buildId)
            ->first();

        if ($existingLike) {
            // Unlike
            $existingLike->delete();
            $build->decrement('likes_count');
            $liked = false;
        } else {
            // Like
            BuildLike::create([
                'user_id' => $user->id,
                'build_id' => $buildId,
            ]);
            $build->increment('likes_count');
            $liked = true;
        }

        return response()->json([
            'liked' => $liked,
            'likes_count' => $build->fresh()->likes_count,
        ]);
    }
}
