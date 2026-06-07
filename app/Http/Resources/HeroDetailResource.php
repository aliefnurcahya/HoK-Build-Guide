<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HeroDetailResource extends HeroResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'lore' => $this->lore,
            'is_active' => $this->is_active,
            'latest_builds' => BuildResource::collection(
                $this->whenLoaded('builds', function () {
                    return $this->builds()->published()->latest()->take(5)->get();
                })
            ),
            'community_tier_votes' => $this->community_tier_votes,
        ]);
    }
}
