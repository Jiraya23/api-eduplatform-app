<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Quiz Resource
 */
final class QuizResource extends JsonResource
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
            'lecon_id' => $this->lecon_id,
            'titre' => $this->titre,
            'description' => $this->description,
            'score_minimal' => $this->score_minimal,
            'est_final' => $this->est_final,
            'questions' => QuestionResource::collection($this->whenLoaded('questions')),
            // Seulement sur submit
            'resultat' => $this->when($isSubmitRoute && isset($this->resultat), [
                'score' => $this->resultat['score'] ?? null,
                'total' => $this->resultat['total'] ?? null,
                'percentage' => $this->resultat['percentage'] ?? null,
                'passed' => $this->resultat['passed'] ?? null,
            ]),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
