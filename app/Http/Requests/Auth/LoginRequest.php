<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Login Request
 * 
 * SRP: Validation authentification
 */
final class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Tout le monde peut tenter de se connecter
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:6'],
            'remember' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'L\'email est obligatoire',
            'email.email' => 'Format d\'email invalide',
            'password.required' => 'Le mot de passe est obligatoire',
            'password.min' => 'Mot de passe trop court',
        ];
    }

    /**
     * Récupérer les credentials
     */
    public function credentials(): array
    {
        return $this->only('email', 'password');
    }

    /**
     * Option "se souvenir de moi"
     */
    public function remember(): bool
    {
        return $this->boolean('remember', false);
    }
}
