<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'category' => $this->category,
            'gold_cost' => $this->gold_cost,
            'icon_url' => $this->icon_url,
            'stats' => $this->stats,
            'passive_name' => $this->passive_name,
            'passive_description' => $this->passive_description,
            'active_description' => $this->active_description,
        ];
    }
}
