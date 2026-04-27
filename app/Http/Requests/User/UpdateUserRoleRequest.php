<?php

declare(strict_types=1);

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Update User Role Request (Admin)
 *
 * SRP: Validation changement de rôle uniquement.
 */
final class UpdateUserRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('super_admin')
            || $this->user()?->hasRole('admin');
    }

    public function rules(): array
    {
        return [
            'role' => ['required', 'string', 'in:admin,formateur,etudiant'],
        ];
    }

    public function messages(): array
    {
        return [
            'role.required' => 'Le rôle est obligatoire',
            'role.in'       => 'Rôle invalide. Valeurs acceptées : admin, formateur, etudiant',
        ];
    }
}
