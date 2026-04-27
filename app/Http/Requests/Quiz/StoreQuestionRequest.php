<?php

declare(strict_types=1);

namespace App\Http\Requests\Quiz;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Store Question Request
 *
 * SRP: Validation création d'une question avec ses réponses.
 */
final class StoreQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('super_admin')
            || $this->user()?->hasRole('admin');
    }

    public function rules(): array
    {
        return [
            'texte'                    => ['required', 'string', 'min:5'],
            'type'                     => ['required', 'in:QCM,VRAI_FAUX'],
            'reponses'                 => ['required', 'array', 'min:2'],
            'reponses.*.texte'         => ['required', 'string'],
            'reponses.*.est_correcte'  => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'texte.required'                   => 'Le texte de la question est obligatoire',
            'texte.min'                        => 'La question doit contenir au moins 5 caractères',
            'type.required'                    => 'Le type de question est obligatoire',
            'type.in'                          => 'Type invalide (QCM ou VRAI_FAUX)',
            'reponses.required'                => 'Au moins 2 réponses sont requises',
            'reponses.min'                     => 'Au moins 2 réponses sont requises',
            'reponses.*.texte.required'        => 'Le texte de chaque réponse est obligatoire',
            'reponses.*.est_correcte.required' => 'Indiquez si chaque réponse est correcte',
        ];
    }

    public function getQuestionData(): array
    {
        return [
            'texte'    => $this->input('texte'),
            'type'     => $this->input('type'),
            'reponses' => $this->input('reponses'),
        ];
    }
}
