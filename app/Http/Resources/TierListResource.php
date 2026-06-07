<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TierListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        $tiers = ['S' => [], 'A' => [], 'B' => [], 'C' => [], 'D' => []];

        // Ensure entries and heroes are loaded
        if ($this->relationLoaded('tierListEntries')) {
            foreach ($this->tierListEntries->sortBy('sort_order') as $entry) {
                if (isset($tiers[$entry->tier]) && $entry->hero) {
                    $tiers[$entry->tier][] = new HeroResource($entry->hero);
                }
            }
        }

        return [
            'id' => $this->id,
            'title' => $this->title,
            'patch_version' => $this->patch_version,
            'description' => $this->description,
            'is_published' => $this->is_published,
            'tiers' => $tiers,
            'created_by' => [
                'name' => $this->creator ? $this->creator->name : null,
            ],
            'created_at' => $this->created_at,
        ];
    }
}
