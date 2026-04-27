<?php

declare(strict_types=1);

namespace App\Http\Requests\Module;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Update Module Request
 *
 * SRP: Validation mise à jour d'un module uniquement.
 * Tous les champs sont optionnels (sometimes).
 */
final class UpdateModuleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('super_admin')
            || $this->user()?->hasRole('admin');
    }

    public function rules(): array
    {
        return [
            'titre' => ['sometimes', 'string', 'min:3', 'max:255'],
            'icone' => ['sometimes', 'nullable', 'string', 'max:50'],
            'ordre' => ['sometimes', 'integer', 'min:0'],
        ];
    }

    public function getModuleData(): array
    {
        return array_filter([
            'titre' => $this->input('titre'),
            'icone' => $this->input('icone'),
            'ordre' => $this->input('ordre'),
        ], fn ($v) => $v !== null);
    }
}
