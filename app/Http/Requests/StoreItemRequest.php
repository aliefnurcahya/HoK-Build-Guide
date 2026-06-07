<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->hasRole(['admin', 'editor']);
    }

    public function rules(): array
    {
        $itemId = $this->route('id') ?? $this->route('item');
        if (is_object($itemId)) {
            $itemId = $itemId->id;
        }

        return [
            'name'               => 'required|string|max:255',
            'category'           => 'required|in:Attack,Defense,Magic,Jungling,Movement,Support',
            'gold_cost'          => 'required|integer|min:0',
            'passive_name'       => 'nullable|string|max:255',
            'passive_description'=> 'nullable|string',
            'active_description' => 'nullable|string',
            'icon'               => 'nullable|image|max:2048',
            'is_active'          => 'nullable|boolean',
            // Stats sent as individual stat[key] fields
            'stats'              => 'nullable|array',
            'stats.*'            => 'nullable|numeric',
        ];
    }
}
