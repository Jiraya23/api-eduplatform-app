<?php

declare(strict_types=1);

namespace App\Http\Requests\Quiz;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Update Quiz Request
 *
 * SRP: Validation mise à jour d'un quiz uniquement.
 * Tous les champs sont optionnels (sometimes).
 */
final class UpdateQuizRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('super_admin')
            || $this->user()?->hasRole('admin');
    }

    public function rules(): array
    {
        return [
            'titre'         => ['sometimes', 'string', 'min:3', 'max:255'],
            'score_minimal' => ['sometimes', 'integer', 'min:0', 'max:100'],
        ];
    }

    public function getQuizData(): array
    {
        return array_filter([
            'titre'         => $this->input('titre'),
            'score_minimal' => $this->input('score_minimal'),
        ], fn ($v) => $v !== null);
    }
}
