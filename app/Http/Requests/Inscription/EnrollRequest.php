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
        return [];
    }

    /**
     * Récupérer l'ID formation depuis la route
     */
    public function getFormationId(): int
    {
        return (int) $this->route('id');
    }

    /**
     * Récupérer l'ID utilisateur (depuis auth)
     */
    public function getUserId(): int
    {
        return $this->user()->id;
    }
}
