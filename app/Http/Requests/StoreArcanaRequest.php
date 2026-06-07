<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreArcanaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->hasRole(['admin', 'editor']);
    }

    public function rules(): array
    {
        return [
            'name'         => 'required|string|max:255',
            'tier'         => 'required|in:1,2,3',
            'gold_per_piece'=> 'required|integer|min:0',
            'max_stack'    => 'required|integer|min:1|max:10',
            'description'  => 'nullable|string',
            'icon'         => 'nullable|image|max:2048',
            // Stats sent as individual stat_bonuses[key] fields
            'stat_bonuses'   => 'nullable|array',
            'stat_bonuses.*' => 'nullable|numeric',
        ];
    }
}
