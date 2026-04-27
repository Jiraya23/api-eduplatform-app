<?php

declare(strict_types=1);

namespace App\Http\Requests\Quiz;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Store Quiz Request
 *
 * SRP: Validation création d'un quiz uniquement.
 */
final class StoreQuizRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('super_admin')
            || $this->user()?->hasRole('admin');
    }

    public function rules(): array
    {
        return [
            'titre'         => ['required', 'string', 'min:3', 'max:255'],
            'score_minimal' => ['required', 'integer', 'min:0', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'titre.required'         => 'Le titre du quiz est obligatoire',
            'titre.min'              => 'Le titre doit contenir au moins 3 caractères',
            'score_minimal.required' => 'Le score minimal est obligatoire',
            'score_minimal.min'      => 'Le score minimal ne peut pas être négatif',
            'score_minimal.max'      => 'Le score minimal ne peut pas dépasser 100',
        ];
    }

    public function getQuizData(): array
    {
        return [
            'titre'         => $this->input('titre'),
            'score_minimal' => $this->input('score_minimal'),
        ];
    }
}
