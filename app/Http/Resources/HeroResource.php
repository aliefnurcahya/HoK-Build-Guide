<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HeroResource extends JsonResource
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
            'role' => $this->role,
            'specialty' => $this->specialty,
            'difficulty' => $this->difficulty,
            'image_url' => $this->image_url,
            'base_stats' => [
                'hp' => $this->base_hp,
                'mana' => $this->base_mana,
                'attack' => $this->base_attack,
                'defense' => $this->base_defense,
                'magic_defense' => $this->base_magic_defense,
                'attack_speed' => $this->base_attack_speed,
                'move_speed' => $this->base_move_speed,
            ],
            'builds_count' => $this->whenLoaded('builds', function () {
                return $this->builds->count();
            }),
            'created_at' => $this->created_at,
        ];
    }
}
