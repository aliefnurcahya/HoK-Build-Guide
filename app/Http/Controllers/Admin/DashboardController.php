<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hero;
use App\Models\Item;
use App\Models\Arcana;
use App\Models\Build;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'heroes'        => Hero::count(),
            'items'         => Item::count(),
            'arcanas'       => Arcana::count(),
            'builds'        => Build::published()->count(),
            'pending_builds'=> Build::where('status', 'pending')->count(),
            'users'         => User::count(),
        ];

        $pendingBuilds = Build::where('status', 'pending')
            ->with(['hero', 'user'])
            ->latest()
            ->take(5)
            ->get();

        $recentUsers = User::latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'pendingBuilds', 'recentUsers'));
    }
}
