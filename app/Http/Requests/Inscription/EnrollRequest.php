<?php

declare(strict_types=1);

namespace App\Http\Requests\Inscription;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Enroll Request
 * 
 * SRP: Validation inscription à une formation
 */
final class EnrollRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Tout utilisateur authentifié peut s'inscrire
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'formation_id' => ['required', 'integer', 'exists:formations,id'],
            'agree_terms' => ['required', 'accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'formation_id.required' => 'Formation requise',
            'formation_id.exists' => 'Formation non trouvée',
            'agree_terms.required' => 'Vous devez accepter les conditions',
            'agree_terms.accepted' => 'Vous devez accepter les conditions',
        ];
    }

    /**
     * Récupérer l'ID formation
     */
    public function getFormationId(): int
    {
        return (int) $this->input('formation_id');
    }

    /**
     * Récupérer l'ID utilisateur (depuis auth)
     */
    public function getUserId(): int
    {
        return $this->user()->id;
    }
}
