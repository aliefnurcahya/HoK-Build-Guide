<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBuildRequest;
use App\Http\Requests\UpdateBuildRequest;
use App\Models\Build;
use App\Models\Hero;
use App\Models\Item;
use App\Models\BattleSpell;
use App\Models\Arcana;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BuildController extends Controller
{
    public function index(Request $request)
    {
        $query = Build::published()->with(['hero', 'user', 'battleSpell']);

        if ($request->filled('hero_id')) {
            $query->where('hero_id', $request->hero_id);
        }

        if ($request->filled('playstyle')) {
            $query->where('playstyle', $request->playstyle);
        }

        if ($request->filled('difficulty')) {
            $query->where('difficulty', $request->difficulty);
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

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

        $builds = $query->paginate(12);
        $heroes = Hero::where('is_active', true)->orderBy('name')->get();

        return view('public.builds.index', compact('builds', 'heroes'));
    }

    public function show($slug)
    {
        $build = Build::where('slug', $slug)
            ->with(['hero', 'user', 'battleSpell', 'buildLikes'])
            ->firstOrFail();

        // Increment views
        $build->incrementViews();

        // Retrieve items in the specific order
        $items = [];
        if ($build->item_order) {
            $items = Item::whereIn('id', $build->item_order)
                ->get()
                ->sortBy(fn($item) => array_search($item->id, $build->item_order))
                ->values();
        }

        // Retrieve arcanas
        $arcanas = [];
        if (isset($build->arcana_config['tier3'])) {
            $arcanaIds = array_column($build->arcana_config['tier3'], 'arcana_id');
            $arcanas = Arcana::whereIn('id', $arcanaIds)->get();
        }

        return view('public.builds.show', compact('build', 'items', 'arcanas'));
    }

    public function create()
    {
        $heroes = Hero::where('is_active', true)->orderBy('name')->get();
        $items = Item::where('is_active', true)->orderBy('name')->get();
        $battleSpells = BattleSpell::orderBy('name')->get();
        $arcanas = Arcana::orderBy('name')->get();

        return view('public.builds.create', compact('heroes', 'items', 'battleSpells', 'arcanas'));
    }

    public function store(StoreBuildRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        
        // If status is not provided, default to draft (or pending approval if published)
        if ($request->has('publish')) {
            $data['status'] = 'pending'; // Pending admin review
        } else {
            $data['status'] = 'draft';
        }

        $data['slug'] = Str::slug($request->title) . '-' . uniqid();
        $data['patch_version'] = 'v1.0.0';

        $build = Build::create($data);

        return redirect()->route('dashboard')->with('success', 'Build created successfully!');
    }

    public function edit($slug)
    {
        $build = Build::where('slug', $slug)->firstOrFail();
        $heroes = Hero::where('is_active', true)->orderBy('name')->get();
        $items = Item::where('is_active', true)->orderBy('name')->get();
        $battleSpells = BattleSpell::orderBy('name')->get();
        $arcanas = Arcana::orderBy('name')->get();

        return view('public.builds.edit', compact('build', 'heroes', 'items', 'battleSpells', 'arcanas'));
    }

    public function update(UpdateBuildRequest $request, $slug)
    {
        $build = Build::where('slug', $slug)->firstOrFail();
        $data = $request->validated();

        if ($request->has('publish')) {
            $data['status'] = 'pending'; // Needs moderation
        } elseif ($request->has('draft')) {
            $data['status'] = 'draft';
        }

        $build->update($data);

        return redirect()->route('dashboard')->with('success', 'Build updated successfully!');
    }

    public function destroy($slug)
    {
        $build = Build::where('slug', $slug)->firstOrFail();
        $build->delete();

        return redirect()->route('dashboard')->with('success', 'Build deleted successfully!');
    }

    public function dashboard()
    {
        $user = auth()->user();
        $myBuilds = Build::where('user_id', $user->id)
            ->with(['hero'])
            ->latest()
            ->paginate(10);

        $all = Build::where('user_id', $user->id)->get();
        $stats = [
            'total_builds'     => $all->count(),
            'published_builds' => $all->where('status', 'published')->count(),
            'total_likes'      => $all->sum('likes_count'),
            'total_views'      => $all->sum('views_count'),
        ];

        return view('dashboard', compact('myBuilds', 'stats'));
    }

    public function incrementView($id)
    {
        $build = Build::findOrFail($id);
        $build->incrementViews();

        return response()->json(['success' => true, 'views_count' => $build->views_count]);
    }
}
