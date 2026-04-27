<?php

declare(strict_types=1);

namespace App\Http\Requests\Module;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Store Module Request
 *
 * SRP: Validation création d'un module uniquement.
 */
final class StoreModuleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('super_admin')
            || $this->user()?->hasRole('admin');
    }

    public function rules(): array
    {
        return [
            'titre'  => ['required', 'string', 'min:3', 'max:255'],
            'icone'  => ['nullable', 'string', 'max:50'],
            'ordre'  => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'titre.required' => 'Le titre du module est obligatoire',
            'titre.min'      => 'Le titre doit contenir au moins 3 caractères',
        ];
    }

    public function getModuleData(): array
    {
        return [
            'titre' => $this->input('titre'),
            'icone' => $this->input('icone'),
            'ordre' => $this->input('ordre'),
        ];
    }
}
