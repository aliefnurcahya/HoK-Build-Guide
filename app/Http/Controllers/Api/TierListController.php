<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TierListResource;
use App\Models\TierList;
use Illuminate\Http\Request;

class TierListController extends Controller
{
    public function latest()
    {
        $tierList = TierList::published()
            ->with(['creator', 'tierListEntries.hero'])
            ->latest()
            ->firstOrFail();

        return new TierListResource($tierList);
    }

    public function show($id)
    {
        $tierList = TierList::with(['creator', 'tierListEntries.hero'])->findOrFail($id);

        return new TierListResource($tierList);
    }
}
