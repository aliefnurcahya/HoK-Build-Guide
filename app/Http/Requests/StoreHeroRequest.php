<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreHeroRequest extends FormRequest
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
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:heroes,slug',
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
