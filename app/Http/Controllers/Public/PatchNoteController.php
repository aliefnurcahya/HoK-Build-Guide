<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\PatchNote;
use App\Models\PatchNoteChange;
use Illuminate\Http\Request;

class PatchNoteController extends Controller
{
    public function index()
    {
        $patchNotes = PatchNote::with(['creator'])
            ->latest('released_at')
            ->paginate(10);

        return view('public.patch-notes.index', compact('patchNotes'));
    }

    public function show($version)
    {
        $patchNote = PatchNote::where('patch_version', $version)
            ->with(['creator', 'patchNoteChanges.changeable'])
            ->firstOrFail();

        // Separate changes by changeable_type (hero / item)
        $heroChanges = $patchNote->patchNoteChanges->where('changeable_type', 'hero')->values();
        $itemChanges = $patchNote->patchNoteChanges->where('changeable_type', 'item')->values();

        return view('public.patch-notes.show', compact('patchNote', 'heroChanges', 'itemChanges'));
    }
}
