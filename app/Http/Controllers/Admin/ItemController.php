<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreItemRequest;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('passive_name', 'like', "%{$search}%")
                  ->orWhere('passive_description', 'like', "%{$search}%")
                  ->orWhere('active_description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $items = $query->orderBy('category')->orderBy('name')->paginate(15);
        return view('admin.items.index', compact('items'));
    }

    public function create()
    {
        return view('admin.items.create');
    }

    public function store(StoreItemRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('icon')) {
            $file = $request->file('icon');
            $filename = time() . '_' . Str::slug($data['name']) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/items', $filename);
            $data['icon'] = $filename;
        }

        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = $request->has('is_active');

        // Filter out empty stat values
        if (isset($data['stats'])) {
            $data['stats'] = array_filter($data['stats'], fn($v) => $v !== null && $v !== '');
        } else {
            $data['stats'] = [];
        }

        Item::create($data);

        return redirect()->route('admin.items.index')->with('success', 'Item created successfully!');
    }

    public function edit($id)
    {
        $item = Item::findOrFail($id);
        return view('admin.items.edit', compact('item'));
    }

    public function update(StoreItemRequest $request, $id)
    {
        $item = Item::findOrFail($id);
        $data = $request->validated();

        if ($request->hasFile('icon')) {
            if ($item->icon && Storage::exists('public/items/' . $item->icon)) {
                Storage::delete('public/items/' . $item->icon);
            }
            $file = $request->file('icon');
            $filename = time() . '_' . Str::slug($data['name']) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/items', $filename);
            $data['icon'] = $filename;
        }

        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = $request->has('is_active');

        // Filter out empty stat values
        if (isset($data['stats'])) {
            $data['stats'] = array_filter($data['stats'], fn($v) => $v !== null && $v !== '');
        } else {
            $data['stats'] = [];
        }

        $item->update($data);

        return redirect()->route('admin.items.index')->with('success', 'Item updated successfully!');
    }

    public function destroy($id)
    {
        $item = Item::findOrFail($id);

        if ($item->icon && Storage::exists('public/items/' . $item->icon)) {
            Storage::delete('public/items/' . $item->icon);
        }

        $item->delete();

        return redirect()->route('admin.items.index')->with('success', 'Item deleted successfully!');
    }
}
