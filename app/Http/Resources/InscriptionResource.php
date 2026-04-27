<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Inscription Resource
 */
final class InscriptionResource extends JsonResource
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
            'user_id' => $this->user_id,
            'formation_id' => $this->formation_id,
            'formation' => new FormationResource($this->whenLoaded('formation')),
            'date_inscription' => $this->date_inscription?->toISOString(),
            'completion_pourcentage' => $this->completion_pourcentage,
            'date_derniere_activite' => $this->date_derniere_activite?->toISOString(),
            'est_completee' => $this->completion_pourcentage >= 100,
            'certificat_delivre' => $this->certificat_delivre,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
