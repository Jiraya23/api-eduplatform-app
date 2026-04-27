<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Formation Resource
 * 
 * Contrôle exactement quels champs d'une formation sont exposés dans l'API.
 */
final class FormationResource extends JsonResource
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
            'titre' => $this->titre,
            'description' => $this->description,
            'description_detaillee' => $this->when($request->routeIs('formations.show'), $this->description_detaillee),
            'image_url' => $this->image_url,
            'niveau' => $this->niveau,
            'duree_estimee' => $this->duree_estimee,
            'prix' => $this->prix,
            'badge' => $this->badge,
            'instructor' => $this->instructor,
            'instructor_role' => $this->instructor_role,
            'est_publiee' => $this->est_publiee,
            'est_featured' => $this->est_featured,
            'categorie' => new CategorieResource($this->whenLoaded('categorie')),
            'modules' => ModuleResource::collection($this->whenLoaded('modules')),
            'lecons_count' => $this->whenCounted('lecons'),
            'progression' => $this->when(isset($this->progression), $this->progression),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
