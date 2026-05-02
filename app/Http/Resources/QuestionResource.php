<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Question Resource
 */
final class QuestionResource extends JsonResource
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
            'quiz_id' => $this->quiz_id,
            'texte' => $this->texte,
            'type' => $this->type, // QCM, VRAI_FAUX, OUVERTE
            'points' => $this->points,
            'ordre' => $this->ordre,
            'reponses' => ReponseResource::collection($this->whenLoaded('reponses')),
            // Sur submit : montrer la bonne réponse
            'bonne_reponse' => $this->when($isSubmitRoute && isset($this->bonne_reponse), $this->bonne_reponse),
            'explication' => $this->when($isSubmitRoute, $this->explication),
        ];
    }
}
