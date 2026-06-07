<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreArcanaRequest;
use App\Models\Arcana;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArcanaController extends Controller
{
    public function index(Request $request)
    {
        $query = Arcana::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('tier')) {
            $query->where('tier', $request->tier);
        }

        $arcanas = $query->orderBy('tier')->orderBy('name')->paginate(15);
        return view('admin.arcanas.index', compact('arcanas'));
    }

    public function create()
    {
        return view('admin.arcanas.create');
    }

    public function store(StoreArcanaRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('icon')) {
            $file = $request->file('icon');
            $filename = time() . '_' . Str::slug($data['name']) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/arcanas', $filename);
            $data['icon'] = $filename;
        }

        $data['slug'] = Str::slug($data['name']);

        // Filter out empty stat_bonus values
        if (isset($data['stat_bonuses'])) {
            $data['stat_bonuses'] = array_filter($data['stat_bonuses'], fn($v) => $v !== null && $v !== '');
        } else {
            $data['stat_bonuses'] = [];
        }

        Arcana::create($data);

        return redirect()->route('admin.arcanas.index')->with('success', 'Arcana created successfully!');
    }

    public function edit($id)
    {
        $arcana = Arcana::findOrFail($id);
        return view('admin.arcanas.edit', compact('arcana'));
    }

    public function update(StoreArcanaRequest $request, $id)
    {
        $arcana = Arcana::findOrFail($id);
        $data = $request->validated();

        if ($request->hasFile('icon')) {
            if ($arcana->icon && Storage::exists('public/arcanas/' . $arcana->icon)) {
                Storage::delete('public/arcanas/' . $arcana->icon);
            }
            $file = $request->file('icon');
            $filename = time() . '_' . Str::slug($data['name']) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/arcanas', $filename);
            $data['icon'] = $filename;
        }

        $data['slug'] = Str::slug($data['name']);

        // Filter out empty stat_bonus values
        if (isset($data['stat_bonuses'])) {
            $data['stat_bonuses'] = array_filter($data['stat_bonuses'], fn($v) => $v !== null && $v !== '');
        } else {
            $data['stat_bonuses'] = [];
        }

        $arcana->update($data);

        return redirect()->route('admin.arcanas.index')->with('success', 'Arcana updated successfully!');
    }

    public function destroy($id)
    {
        $arcana = Arcana::findOrFail($id);

        if ($arcana->icon && Storage::exists('public/arcanas/' . $arcana->icon)) {
            Storage::delete('public/arcanas/' . $arcana->icon);
        }

        $arcana->delete();

        return redirect()->route('admin.arcanas.index')->with('success', 'Arcana deleted successfully!');
    }
}
