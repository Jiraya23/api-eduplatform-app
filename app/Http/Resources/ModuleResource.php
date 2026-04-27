<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Module Resource
 */
final class ModuleResource extends JsonResource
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
            'formation_id' => $this->formation_id,
            'titre' => $this->titre,
            'description' => $this->description,
            'ordre' => $this->ordre,
            'lecons_count' => $this->whenCounted('lecons'),
            'lecons' => LeconResource::collection($this->whenLoaded('lecons')),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
