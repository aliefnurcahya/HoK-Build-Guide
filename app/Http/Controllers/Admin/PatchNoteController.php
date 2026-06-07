<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PatchNote;
use App\Models\PatchNoteChange;
use App\Models\Hero;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PatchNoteController extends Controller
{
    public function index()
    {
        $patchNotes = PatchNote::with(['creator'])->latest('released_at')->paginate(10);
        return view('admin.patch-notes.index', compact('patchNotes'));
    }

    public function create()
    {
        $heroes = Hero::where('is_active', true)->orderBy('name')->get();
        $items = Item::where('is_active', true)->orderBy('name')->get();
        
        return view('admin.patch-notes.create', compact('heroes', 'items'));
    }

    public function store(Request $request)
    {
        // Filter out empty change rows before validation
        if ($request->has('changes')) {
            $filtered = collect($request->input('changes', []))
                ->filter(fn($c) => !empty($c['changeable_type']) && !empty($c['changeable_id']))
                ->values()
                ->toArray();
            $request->merge(['changes' => $filtered ?: null]);
        }

        $rules = [
            'patch_version' => 'required|string|max:255|unique:patch_notes,patch_version',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'released_at' => 'required|date',
            'changes' => 'nullable|array',
        ];

        if ($request->filled('changes')) {
            $rules['changes.*.changeable_type'] = 'required|in:hero,item';
            $rules['changes.*.changeable_id']   = 'required|integer|min:1';
            $rules['changes.*.change_type']     = 'required|in:buff,nerf,rework,new,other';
            $rules['changes.*.description']     = 'required|string';
        }

        $request->validate($rules);

        DB::transaction(function () use ($request) {
            $patchNote = PatchNote::create([
                'patch_version' => $request->patch_version,
                'title'         => $request->title,
                'content'       => $request->content,
                'released_at'   => $request->released_at,
                'created_by'    => auth()->id(),
            ]);

            foreach ($request->input('changes', []) as $changeData) {
                if (empty($changeData['changeable_type']) || empty($changeData['changeable_id'])) {
                    continue;
                }
                PatchNoteChange::create([
                    'patch_note_id'   => $patchNote->id,
                    'changeable_type' => $changeData['changeable_type'],
                    'changeable_id'   => $changeData['changeable_id'],
                    'change_type'     => $changeData['change_type'],
                    'description'     => $changeData['description'],
                ]);
            }
        });

        return redirect()->route('admin.patch-notes.index')->with('success', 'Patch Note created successfully!');
    }

    public function edit($id)
    {
        $patchNote = PatchNote::with(['patchNoteChanges'])->findOrFail($id);
        $heroes = Hero::where('is_active', true)->orderBy('name')->get();
        $items = Item::where('is_active', true)->orderBy('name')->get();

        return view('admin.patch-notes.edit', compact('patchNote', 'heroes', 'items'));
    }

    public function update(Request $request, $id)
    {
        $patchNote = PatchNote::findOrFail($id);

        // Filter out empty change rows before validation
        if ($request->has('changes')) {
            $filtered = collect($request->input('changes', []))
                ->filter(fn($c) => !empty($c['changeable_type']) && !empty($c['changeable_id']))
                ->values()
                ->toArray();
            $request->merge(['changes' => $filtered ?: null]);
        }

        $rules = [
            'patch_version' => 'required|string|max:255|unique:patch_notes,patch_version,' . $id,
            'title'         => 'required|string|max:255',
            'content'       => 'required|string',
            'released_at'   => 'required|date',
            'changes'       => 'nullable|array',
        ];

        if ($request->filled('changes')) {
            $rules['changes.*.changeable_type'] = 'required|in:hero,item';
            $rules['changes.*.changeable_id']   = 'required|integer|min:1';
            $rules['changes.*.change_type']     = 'required|in:buff,nerf,rework,new,other';
            $rules['changes.*.description']     = 'required|string';
        }

        $request->validate($rules);

        DB::transaction(function () use ($request, $patchNote) {
            $patchNote->update([
                'patch_version' => $request->patch_version,
                'title'         => $request->title,
                'content'       => $request->content,
                'released_at'   => $request->released_at,
            ]);

            // Clear old changes and insert new ones
            $patchNote->patchNoteChanges()->delete();

            foreach ($request->input('changes', []) as $changeData) {
                if (empty($changeData['changeable_type']) || empty($changeData['changeable_id'])) {
                    continue;
                }
                PatchNoteChange::create([
                    'patch_note_id'   => $patchNote->id,
                    'changeable_type' => $changeData['changeable_type'],
                    'changeable_id'   => $changeData['changeable_id'],
                    'change_type'     => $changeData['change_type'],
                    'description'     => $changeData['description'],
                ]);
            }
        });

        return redirect()->route('admin.patch-notes.index')->with('success', 'Patch Note updated successfully!');
    }

    public function destroy($id)
    {
        $patchNote = PatchNote::findOrFail($id);
        $patchNote->delete(); // Cascading delete will delete changes

        return redirect()->route('admin.patch-notes.index')->with('success', 'Patch Note deleted successfully!');
    }
}
