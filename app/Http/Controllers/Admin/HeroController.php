<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHeroRequest;
use App\Http\Requests\UpdateHeroRequest;
use App\Models\Hero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HeroController extends Controller
{
    public function index(Request $request)
    {
        $query = Hero::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('specialty', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $heroes = $query->orderBy('name')->paginate(10);
        return view('admin.heroes.index', compact('heroes'));
    }

    public function create()
    {
        return view('admin.heroes.create');
    }

    public function store(StoreHeroRequest $request)
    {
        $data = $request->validated();
        
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . Str::slug($data['name']) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/heroes', $filename);
            $data['image'] = $filename;
        }

        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = $request->has('is_active');

        Hero::create($data);

        return redirect()->route('admin.heroes.index')->with('success', 'Hero created successfully!');
    }

    public function edit($id)
    {
        $hero = Hero::findOrFail($id);
        return view('admin.heroes.edit', compact('hero'));
    }

    public function update(UpdateHeroRequest $request, $id)
    {
        $hero = Hero::findOrFail($id);
        $data = $request->validated();

        if ($request->hasFile('image')) {
            // Delete old image
            if ($hero->image && Storage::exists('public/heroes/' . $hero->image)) {
                Storage::delete('public/heroes/' . $hero->image);
            }

            $file = $request->file('image');
            $filename = time() . '_' . Str::slug($data['name']) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/heroes', $filename);
            $data['image'] = $filename;
        }

        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = $request->has('is_active');

        $hero->update($data);

        return redirect()->route('admin.heroes.index')->with('success', 'Hero updated successfully!');
    }

    public function destroy($id)
    {
        $hero = Hero::findOrFail($id);

        if ($hero->image && Storage::exists('public/heroes/' . $hero->image)) {
            Storage::delete('public/heroes/' . $hero->image);
        }

        $hero->delete();

        return redirect()->route('admin.heroes.index')->with('success', 'Hero deleted successfully!');
    }
}
