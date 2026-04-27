<?php

declare(strict_types=1);

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Update User Request (Admin)
 *
 * SRP: Validation mise à jour profil utilisateur.
 * Tous les champs sont optionnels (sometimes).
 */
final class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('super_admin')
            || $this->user()?->hasRole('admin');
    }

    public function rules(): array
    {
        $userId = $this->route('id');

        return [
            'first_name' => ['sometimes', 'string', 'max:100', 'regex:/^[\pL\s\-]+$/u'],
            'last_name'  => ['sometimes', 'string', 'max:100', 'regex:/^[\pL\s\-]+$/u'],
            'email'      => ['sometimes', 'email', Rule::unique('users', 'email')->ignore($userId)],
            'avatar_url' => ['sometimes', 'nullable', 'url', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique'       => 'Cet email est déjà utilisé par un autre compte',
            'first_name.regex'   => 'Le prénom ne peut contenir que des lettres',
            'last_name.regex'    => 'Le nom ne peut contenir que des lettres',
        ];
    }

    public function getUserData(): array
    {
        return array_filter([
            'first_name' => $this->input('first_name'),
            'last_name'  => $this->input('last_name'),
            'email'      => $this->input('email'),
            'avatar_url' => $this->input('avatar_url'),
        ], fn ($v) => $v !== null);
    }
}
