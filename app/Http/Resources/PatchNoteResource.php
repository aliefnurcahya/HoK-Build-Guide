<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PatchNoteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'patch_version' => $this->patch_version,
            'title' => $this->title,
            'content' => $this->content,
            'released_at' => $this->released_at,
            'creator' => $this->creator ? [
                'name' => $this->creator->name,
            ] : null,
            'changes' => $this->whenLoaded('patchNoteChanges', function () {
                return $this->patchNoteChanges->map(fn($change) => [
                    'id' => $change->id,
                    'changeable_type' => $change->changeable_type,
                    'changeable_id' => $change->changeable_id,
                    'change_type' => $change->change_type,
                    'description' => $change->description,
                ]);
            }),
            'created_at' => $this->created_at,
        ];
    }
}
