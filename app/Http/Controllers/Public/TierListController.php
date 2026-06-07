<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\TierList;
use App\Models\TierListEntry;
use App\Models\Hero;
use Illuminate\Http\Request;

class TierListController extends Controller
{
    public function index()
    {
        $latestTierList = TierList::published()
            ->with(['creator', 'tierListEntries.hero'])
            ->latest()
            ->first();

        $tierlists = TierList::published()
            ->with(['creator'])
            ->latest()
            ->paginate(12);

        $tiers = ['S', 'A', 'B', 'C', 'D'];
        $groupedHeroes = [];

        if ($latestTierList) {
            foreach ($tiers as $tier) {
                $groupedHeroes[$tier] = $latestTierList->tierListEntries()
                    ->where('tier', $tier)
                    ->with('hero')
                    ->get()
                    ->sortBy('sort_order')
                    ->pluck('hero')
                    ->filter();
            }
        }

        return view('public.tierlist.index', compact('latestTierList', 'tierlists', 'groupedHeroes', 'tiers'));
    }

    public function show($id)
    {
        $tierlist = TierList::published()
            ->with(['creator', 'tierListEntries.hero'])
            ->findOrFail($id);

        $tiers = ['S', 'A', 'B', 'C', 'D'];
        $groupedHeroes = [];

        foreach ($tiers as $tier) {
            $groupedHeroes[$tier] = $tierlist->tierListEntries()
                ->where('tier', $tier)
                ->with('hero')
                ->get()
                ->sortBy('sort_order')
                ->pluck('hero')
                ->filter();
        }

        return view('public.tierlist.show', compact('tierlist', 'groupedHeroes', 'tiers'));
    }
}
