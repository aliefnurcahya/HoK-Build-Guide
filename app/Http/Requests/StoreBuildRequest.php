<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBuildRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'hero_id' => 'required|exists:heroes,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'playstyle' => 'required|in:Early,Mid,Late,AllAround',
            'difficulty' => 'required|in:Easy,Medium,Hard',
            'battle_spell_id' => 'nullable|exists:battle_spells,id',
            'item_order' => 'required|array|max:6',
            'item_order.*' => 'exists:items,id',
            'arcana_config' => 'required|array',
            'skill_order' => 'required|array|size:15',
            'skill_order.*' => 'string|in:S1,S2,ULT',
            'status' => 'nullable|in:draft,published,pending,rejected',
        ];
    }
}
