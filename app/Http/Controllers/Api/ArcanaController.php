<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ArcanaResource;
use App\Models\Arcana;
use Illuminate\Http\Request;

class ArcanaController extends Controller
{
    public function index(Request $request)
    {
        $query = Arcana::query();

        if ($request->has('tier')) {
            $query->where('tier', $request->tier);
        }

        $arcanas = $query->get();

        return ArcanaResource::collection($arcanas);
    }

    public function show($id)
    {
        $arcana = Arcana::findOrFail($id);
        return new ArcanaResource($arcana);
    }
}
