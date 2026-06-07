<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Hero;
use Illuminate\Http\Request;

class HeroController extends Controller
{
    public function index(Request $request)
    {
        $query = Hero::where('is_active', true);

        // Filter by role
        if ($request->has('role')) {
            $query->where('role', $request->role);
        }

        // Search by name
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $heroes = $query->paginate(12);
        
        $roles = ['Tank', 'Fighter', 'Assassin', 'Mage', 'Marksman', 'Support'];

        return view('public.heroes.index', compact('heroes', 'roles'));
    }

    public function show($slug)
    {
        $hero = Hero::where('slug', $slug)
            ->where('is_active', true)
            ->with(['builds' => function ($query) {
                $query->published()->with(['user'])->latest();
            }])
            ->firstOrFail();

        return view('public.heroes.show', compact('hero'));
    }
}
