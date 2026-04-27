<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Lecon Resource
 */
final class LeconResource extends JsonResource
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
            'module_id' => $this->module_id,
            'titre' => $this->titre,
            'description' => $this->description,
            'duree_minutes' => $this->duree_minutes,
            'video_url' => $this->when($this->video_url, $this->video_url),
            'contenu' => $this->when($request->routeIs('lecons.show'), $this->contenu),
            'type_contenu' => $this->type_contenu,
            'ordre' => $this->ordre,
            'est_gratuit' => $this->est_gratuit,
            'quiz' => new QuizResource($this->whenLoaded('quiz')),
            'completed' => $this->when(isset($this->completed), $this->completed),
            'next_lecon_id' => $this->when(isset($this->next_lecon_id), $this->next_lecon_id),
            'previous_lecon_id' => $this->when(isset($this->previous_lecon_id), $this->previous_lecon_id),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
