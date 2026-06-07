<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BattleSpell;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BattleSpellController extends Controller
{
    public function index()
    {
        $battleSpells = BattleSpell::orderBy('name')->paginate(10);
        return view('admin.battle-spells.index', compact('battleSpells'));
    }

    public function create()
    {
        return view('admin.battle-spells.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:battle_spells,name',
            'description' => 'required|string',
            'cooldown' => 'required|integer|min:0',
            'icon' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('icon')) {
            $file = $request->file('icon');
            $filename = time() . '_' . Str::slug($data['name']) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/spells', $filename);
            $data['icon'] = $filename;
        }

        BattleSpell::create($data);

        return redirect()->route('admin.battle-spells.index')->with('success', 'Battle Spell created successfully!');
    }

    public function edit($id)
    {
        $battleSpell = BattleSpell::findOrFail($id);
        return view('admin.battle-spells.edit', compact('battleSpell'));
    }

    public function update(Request $request, $id)
    {
        $battleSpell = BattleSpell::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:battle_spells,name,' . $id,
            'description' => 'required|string',
            'cooldown' => 'required|integer|min:0',
            'icon' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('icon')) {
            // Delete old icon
            if ($battleSpell->icon && Storage::exists('public/spells/' . $battleSpell->icon)) {
                Storage::delete('public/spells/' . $battleSpell->icon);
            }

            $file = $request->file('icon');
            $filename = time() . '_' . Str::slug($data['name']) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/spells', $filename);
            $data['icon'] = $filename;
        }

        $battleSpell->update($data);

        return redirect()->route('admin.battle-spells.index')->with('success', 'Battle Spell updated successfully!');
    }

    public function destroy($id)
    {
        $battleSpell = BattleSpell::findOrFail($id);

        if ($battleSpell->icon && Storage::exists('public/spells/' . $battleSpell->icon)) {
            Storage::delete('public/spells/' . $battleSpell->icon);
        }

        $battleSpell->delete();

        return redirect()->route('admin.battle-spells.index')->with('success', 'Battle Spell deleted successfully!');
    }
}
