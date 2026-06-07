<?php

namespace App\Http\Controllers\Ajax;

use App\Http\Controllers\Controller;
use App\Models\Hero;
use App\Models\HeroVote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HeroVoteController extends Controller
{
    public function vote(Request $request, $heroId)
    {
        $request->validate([
            'tier' => 'required|in:S,A,B,C,D',
        ]);

        $hero = Hero::findOrFail($heroId);
        $userId = Auth::id();

        // Create or update vote
        HeroVote::updateOrCreate(
            ['user_id' => $userId, 'hero_id' => $heroId],
            ['tier' => $request->tier]
        );

        // Calculate new distribution
        $distribution = [
            'S' => 0,
            'A' => 0,
            'B' => 0,
            'C' => 0,
            'D' => 0,
        ];

        $votes = HeroVote::where('hero_id', $heroId)
            ->selectRaw('tier, count(*) as count')
            ->groupBy('tier')
            ->pluck('count', 'tier')
            ->toArray();

        foreach ($votes as $tier => $count) {
            $distribution[$tier] = (int) $count;
        }

        return response()->json([
            'success' => true,
            'votes' => $distribution,
            'user_vote' => $request->tier,
        ]);
    }
}
