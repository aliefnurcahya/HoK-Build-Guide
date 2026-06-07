<?php

namespace App\Http\Controllers\Ajax;

use App\Http\Controllers\Controller;
use App\Http\Resources\HeroResource;
use App\Http\Resources\ItemResource;
use App\Models\Hero;
use App\Models\Item;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function searchHeroes(Request $request)
    {
        $query   = $request->get('q');
        $role    = $request->get('role');
        $perPage = (int) $request->get('per_page', 24);
        $page    = (int) $request->get('page', 1);

        $heroQuery = Hero::where('is_active', true)->orderBy('name');

        if ($query) {
            $heroQuery->where('name', 'like', '%' . $query . '%');
        }

        if ($role) {
            $heroQuery->where('role', $role);
        }

        $heroes = $heroQuery->paginate($perPage, ['*'], 'page', $page);

        // Build a clean JSON response the Alpine.js frontend can parse
        return response()->json([
            'data' => $heroes->getCollection()->map(function ($hero) {
                return [
                    'id'        => $hero->id,
                    'name'      => $hero->name,
                    'slug'      => $hero->slug,
                    'role'      => $hero->role,
                    'specialty' => $hero->specialty,
                    'difficulty'=> $hero->difficulty,
                    'image_url' => $hero->image_url,
                ];
            })->values(),
            'meta' => [
                'current_page' => $heroes->currentPage(),
                'last_page'    => $heroes->lastPage(),
                'total'        => $heroes->total(),
                'has_more'     => $heroes->hasMorePages(),
                'per_page'     => $heroes->perPage(),
            ],
        ]);
    }

    public function searchItems(Request $request)
    {
        $query    = $request->get('q');
        $category = $request->get('category');

        $itemQuery = Item::where('is_active', true);

        if ($query) {
            $itemQuery->where('name', 'like', '%' . $query . '%');
        }

        if ($category) {
            $itemQuery->where('category', $category);
        }

        $items = $itemQuery->limit(20)->get();

        return ItemResource::collection($items);
    }
}
