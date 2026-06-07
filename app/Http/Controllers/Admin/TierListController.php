<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TierList;
use App\Models\TierListEntry;
use App\Models\Hero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TierListController extends Controller
{
    public function index()
    {
        $tierlists = TierList::with(['creator'])->latest()->paginate(10);
        return view('admin.tierlists.index', compact('tierlists'));
    }

    public function create()
    {
        return view('admin.tierlists.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'patch_version' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_published' => 'nullable|boolean',
        ]);

        $data['created_by'] = auth()->id();
        $data['is_published'] = $request->has('is_published');

        $tierList = TierList::create($data);

        return redirect()->route('admin.tierlists.edit', $tierList->id)
            ->with('success', 'Tier List created successfully! Now arrange the heroes.');
    }

    public function edit($id)
    {
        $tierList = TierList::with(['tierListEntries.hero'])->findOrFail($id);
        
        $tiers = ['S', 'A', 'B', 'C', 'D'];
        $rankedHeroes = [];
        
        foreach ($tiers as $tier) {
            $rankedHeroes[$tier] = $tierList->tierListEntries
                ->where('tier', $tier)
                ->sortBy('sort_order');
        }

        $rankedHeroIds = $tierList->tierListEntries->pluck('hero_id')->toArray();
        $unrankedHeroes = Hero::where('is_active', true)
            ->whereNotIn('id', $rankedHeroIds)
            ->orderBy('name')
            ->get();

        return view('admin.tierlists.edit', compact('tierList', 'rankedHeroes', 'unrankedHeroes', 'tiers'));
    }

    public function update(Request $request, $id)
    {
        $tierList = TierList::findOrFail($id);
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'patch_version' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_published' => 'nullable|boolean',
        ]);

        $data['is_published'] = $request->has('is_published');

        $tierList->update($data);

        return redirect()->route('admin.tierlists.index')->with('success', 'Tier List metadata updated successfully!');
    }

    public function arrange(Request $request, $id)
    {
        TierList::findOrFail($id);

        $request->validate([
            'entries' => 'required|array',
            'entries.*.hero_id' => 'required|integer|exists:heroes,id',
            'entries.*.tier' => 'required|in:S,A,B,C,D',
            'entries.*.sort_order' => 'required|integer',
        ]);

        DB::transaction(function () use ($request, $id) {
            TierListEntry::where('tier_list_id', $id)->delete();

            foreach ($request->entries as $entry) {
                TierListEntry::create([
                    'tier_list_id' => $id,
                    'hero_id'      => $entry['hero_id'],
                    'tier'         => $entry['tier'],
                    'sort_order'   => $entry['sort_order'],
                    'notes'        => $entry['notes'] ?? '',
                ]);
            }
        });

        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        $tierList = TierList::findOrFail($id);
        $tierList->delete(); // Cascading delete will handle entries if set up or we can delete manually

        return redirect()->route('admin.tierlists.index')->with('success', 'Tier List deleted successfully!');
    }
}
