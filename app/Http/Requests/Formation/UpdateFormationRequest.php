<?php

declare(strict_types=1);

namespace App\Http\Requests\Formation;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Update Formation Request
 * 
 * SRP: Validation dédiée à la mise à jour
 * Règles différentes de la création (plus souples)
 */
final class UpdateFormationRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Admin, formateur propriétaire, ou super admin
        return $this->user()?->hasRole('admin') || 
               $this->user()?->hasRole('super_admin');
    }

    public function rules(): array
    {
        return [
            'titre' => ['sometimes', 'string', 'max:255', 'min:3'],
            'description' => ['sometimes', 'string', 'min:10'],
            'description_detaillee' => ['nullable', 'string'],
            'description_supplementaire' => ['nullable', 'string'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'niveau' => ['sometimes', 'in:DEBUTANT,INTERMEDIAIRE,AVANCE'],
            'duree_estimee' => ['nullable', 'string', 'max:50'],
            'prix' => ['sometimes', 'numeric', 'min:0'],
            'badge' => ['sometimes', 'in:FREE,BESTSELLER,NEW,POPULAR'],
            'categorie_id' => ['sometimes', 'integer', 'exists:categories,id'],
            'instructor' => ['sometimes', 'string', 'max:100'],
            'instructor_role' => ['nullable', 'string', 'max:100'],
            'est_publiee' => ['boolean'],
            'est_featured' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'titre.min' => 'Le titre doit faire au moins 3 caractères',
            'description.min' => 'La description doit faire au moins 10 caractères',
            'niveau.in' => 'Niveau invalide',
            'categorie_id.exists' => 'Catégorie non trouvée',
        ];
    }

    /**
     * Récupérer uniquement les champs modifiés
     */
    public function getUpdateData(): array
    {
        return $this->only([
            'titre', 'description', 'description_detaillee', 
            'description_supplementaire', 'image_url', 'niveau',
            'duree_estimee', 'prix', 'badge', 'categorie_id',
            'instructor', 'instructor_role', 'est_publiee', 'est_featured'
        ]);
    }
}
