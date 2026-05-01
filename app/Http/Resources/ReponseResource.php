<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Reponse Resource
 */
final class ReponseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $isSubmitRoute = $request->routeIs('api.quiz.submit');
        
        return [
            'id' => $this->id,
            'question_id' => $this->question_id,
            'texte' => $this->texte,
            'ordre' => $this->ordre,
            // Ne pas exposer est_correcte sur GET quiz, seulement après submit
            'est_correcte' => $this->when($isSubmitRoute, $this->est_correcte),
        ];
    }
}
