<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BuildResource;
use App\Models\Build;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BuildController extends Controller
{
    public function index(Request $request)
    {
        $query = Build::query()
            ->published()
            ->with(['user', 'hero', 'battleSpell']);

        // Filter by hero
        if ($request->has('hero_id')) {
            $query->where('hero_id', $request->hero_id);
        }

        // Sort options
        switch ($request->get('sort', 'latest')) {
            case 'popular':
                $query->orderBy('likes_count', 'desc');
                break;
            case 'views':
                $query->orderBy('views_count', 'desc');
                break;
            default:
                $query->latest();
        }

        $builds = $query->paginate($request->get('per_page', 12));

        return BuildResource::collection($builds);
    }

    public function show($id)
    {
        $build = Build::with(['user', 'hero', 'battleSpell'])->findOrFail($id);
        
        // Increment view count
        $build->incrementViews();

        return new BuildResource($build);
    }

    public function store(Request $request)
    {
        $request->validate([
            'hero_id' => 'required|exists:heroes,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'playstyle' => 'required|in:Early,Mid,Late,AllAround',
            'difficulty' => 'required|in:Easy,Medium,Hard',
            'battle_spell_id' => 'nullable|exists:battle_spells,id',
            'arcana_config' => 'required|array',
            'item_order' => 'required|array|max:6',
            'skill_order' => 'required|array|size:15',
        ]);

        $build = Build::create([
            'user_id' => Auth::id(),
            'hero_id' => $request->hero_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'description' => $request->description,
            'playstyle' => $request->playstyle,
            'difficulty' => $request->difficulty,
            'battle_spell_id' => $request->battle_spell_id,
            'arcana_config' => $request->arcana_config,
            'item_order' => $request->item_order,
            'skill_order' => $request->skill_order,
            'status' => 'published',
            'patch_version' => $request->patch_version,
        ]);

        return new BuildResource($build->load(['user', 'hero', 'battleSpell']));
    }

    public function update(Request $request, $id)
    {
        $build = Build::findOrFail($id);
        
        // Check if user owns this build
        if ($build->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'playstyle' => 'sometimes|in:Early,Mid,Late,AllAround',
            'difficulty' => 'sometimes|in:Easy,Medium,Hard',
            'battle_spell_id' => 'nullable|exists:battle_spells,id',
            'arcana_config' => 'sometimes|array',
            'item_order' => 'sometimes|array|max:6',
            'skill_order' => 'sometimes|array|size:15',
        ]);

        $build->update($request->only([
            'title', 'description', 'playstyle', 'difficulty',
            'battle_spell_id', 'arcana_config', 'item_order', 'skill_order'
        ]));

        if ($request->has('title')) {
            $build->slug = Str::slug($request->title);
            $build->save();
        }

        return new BuildResource($build->load(['user', 'hero', 'battleSpell']));
    }

    public function destroy($id)
    {
        $build = Build::findOrFail($id);
        
        // Check if user owns this build
        if ($build->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $build->delete();

        return response()->json(['message' => 'Build deleted successfully']);
    }
}
