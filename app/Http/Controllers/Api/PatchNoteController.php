<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PatchNoteResource;
use App\Models\PatchNote;
use Illuminate\Http\Request;

class PatchNoteController extends Controller
{
    public function index()
    {
        $patchNotes = PatchNote::with(['creator', 'patchNoteChanges'])
            ->latest('released_at')
            ->get();

        return PatchNoteResource::collection($patchNotes);
    }
}
