<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BuildResource extends JsonResource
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
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'playstyle' => $this->playstyle,
            'difficulty' => $this->difficulty,
            'hero' => new HeroResource($this->whenLoaded('hero')),
            'author' => [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'username' => $this->user->username,
                'avatar' => $this->user->avatar_url,
            ],
            'battle_spell' => $this->whenLoaded('battleSpell', function () {
                return [
                    'id' => $this->battleSpell->id,
                    'name' => $this->battleSpell->name,
                    'icon_url' => $this->battleSpell->icon_url,
                ];
            }),
            'arcana_config' => $this->arcana_config,
            'item_order' => $this->item_order ? ItemResource::collection(
                \App\Models\Item::whereIn('id', $this->item_order)
                    ->get()
                    ->sortBy(function ($item) {
                        return array_search($item->id, $this->item_order);
                    })
                    ->values()
            ) : [],
            'skill_order' => $this->skill_order,
            'status' => $this->status,
            'views_count' => $this->views_count,
            'likes_count' => $this->likes_count,
            'liked_by_current_user' => $this->liked_by_current_user,
            'patch_version' => $this->patch_version,
            'created_at' => $this->created_at,
        ];
    }
}
