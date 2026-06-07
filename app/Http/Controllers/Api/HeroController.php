<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\HeroResource;
use App\Http\Resources\HeroDetailResource;
use App\Http\Resources\BuildResource;
use App\Models\Hero;
use Illuminate\Http\Request;

class HeroController extends Controller
{
    public function index(Request $request)
    {
        $query = Hero::query()->where('is_active', true);

        // Filter by role
        if ($request->has('role')) {
            $query->where('role', $request->role);
        }

        // Search by name
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $heroes = $query->paginate($request->get('per_page', 15));

        return HeroResource::collection($heroes);
    }

    public function show($id)
    {
        $hero = Hero::with(['builds' => function ($query) {
            $query->published()->latest();
        }])->findOrFail($id);

        return new HeroDetailResource($hero);
    }

    public function builds($id, Request $request)
    {
        $hero = Hero::findOrFail($id);
        
        $builds = $hero->builds()
            ->published()
            ->with(['user', 'battleSpell'])
            ->latest()
            ->paginate($request->get('per_page', 10));

        return BuildResource::collection($builds);
    }
}
