<?php

declare(strict_types=1);

namespace App\Http\Requests\Quiz;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Update Question Request
 *
 * SRP: Validation mise à jour d'une question.
 * Tous les champs sont optionnels (sometimes).
 */
final class UpdateQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('super_admin')
            || $this->user()?->hasRole('admin');
    }

    public function rules(): array
    {
        return [
            'texte' => ['sometimes', 'string', 'min:5'],
            'type'  => ['sometimes', 'in:QCM,VRAI_FAUX'],
        ];
    }

    public function getQuestionData(): array
    {
        return array_filter([
            'texte' => $this->input('texte'),
            'type'  => $this->input('type'),
        ], fn ($v) => $v !== null);
    }
}
