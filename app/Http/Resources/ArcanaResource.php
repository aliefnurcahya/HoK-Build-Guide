<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArcanaResource extends JsonResource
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
            'tier' => $this->tier,
            'icon_url' => $this->icon_url,
            'stat_bonuses' => $this->stat_bonuses,
            'gold_per_piece' => $this->gold_per_piece,
            'max_stack' => $this->max_stack,
            'total_cost' => $this->total_cost,
            'description' => $this->description,
        ];
    }
}
