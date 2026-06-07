<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHeroRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->hasRole(['admin', 'editor']);
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $heroId = $this->route('id') ?? $this->route('hero');
        // Handle object injection if Route Model Binding is used
        if (is_object($heroId)) {
            $heroId = $heroId->id;
        }

        return [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:heroes,slug,' . $heroId,
            'role' => 'required|in:Tank,Fighter,Assassin,Mage,Marksman,Support',
            'specialty' => 'required|string|max:255',
            'difficulty' => 'required|in:Easy,Medium,Hard',
            'lore' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'base_hp' => 'required|integer|min:1',
            'base_mana' => 'required|integer|min:0',
            'base_attack' => 'required|integer|min:1',
            'base_defense' => 'required|integer|min:1',
            'base_magic_defense' => 'required|integer|min:1',
            'base_attack_speed' => 'required|numeric|min:0',
            'base_move_speed' => 'required|integer|min:1',
            'is_active' => 'nullable|boolean',
        ];
    }
}
