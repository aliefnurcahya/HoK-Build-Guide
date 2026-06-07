<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Hero;
use App\Models\Build;
use App\Models\TierList;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $heroes = Hero::where('is_active', true)
            ->orderBy('name')
            ->take(12)
            ->get();

        $latestBuilds = Build::published()
            ->with(['hero', 'user'])
            ->latest()
            ->take(8)
            ->get();

        $latestTierList = TierList::published()
            ->with(['creator'])
            ->latest()
            ->first();

        return view('public.home.index', compact('heroes', 'latestBuilds', 'latestTierList'));
    }
}
