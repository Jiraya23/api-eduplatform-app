<?php

declare(strict_types=1);

namespace App\Http\Requests\Formation;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Store Formation Request
 * 
 * SOLID - SRP: Validation dédiée à la création de formation
 * Contrat strict des données entrantes
 */
final class StoreFormationRequest extends FormRequest
{
    /**
     * Déterminer si l'utilisateur est autorisé
     */
    public function authorize(): bool
    {
        // Seuls les admins/super_admin/formateurs peuvent créer
        return $this->user()?->hasRole('admin') || 
               $this->user()?->hasRole('super_admin') ||
               $this->user()?->hasRole('formateur');
    }

    /**
     * Règles de validation
     */
    public function rules(): array
    {
        return [
            'titre' => ['required', 'string', 'max:255', 'min:3'],
            'description' => ['required', 'string', 'min:10'],
            'description_detaillee' => ['nullable', 'string'],
            'description_supplementaire' => ['nullable', 'string'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'niveau' => ['required', 'in:DEBUTANT,INTERMEDIAIRE,AVANCE'],
            'duree_estimee' => ['nullable', 'string', 'max:50'],
            'prix' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'badge' => ['required', 'in:FREE,BESTSELLER,NEW,POPULAR'],
            'categorie_id' => ['required', 'integer', 'exists:categories,id'],
            'instructor' => ['required', 'string', 'max:100'],
            'instructor_role' => ['nullable', 'string', 'max:100'],
            'est_publiee' => ['boolean'],
            'est_featured' => ['boolean'],
        ];
    }

    /**
     * Messages d'erreur personnalisés
     */
    public function messages(): array
    {
        return [
            'titre.required' => 'Le titre est obligatoire',
            'titre.min' => 'Le titre doit faire au moins 3 caractères',
            'description.required' => 'La description est obligatoire',
            'description.min' => 'La description doit faire au moins 10 caractères',
            'niveau.required' => 'Le niveau est obligatoire',
            'niveau.in' => 'Niveau invalide (DEBUTANT, INTERMEDIAIRE, AVANCE)',
            'prix.required' => 'Le prix est obligatoire',
            'prix.min' => 'Le prix ne peut pas être négatif',
            'badge.in' => 'Badge invalide',
            'categorie_id.exists' => 'Catégorie non trouvée',
            'image_url.url' => 'URL d\'image invalide',
        ];
    }

    /**
     * Attributs personnalisés
     */
    public function attributes(): array
    {
        return [
            'titre' => 'titre de la formation',
            'description' => 'description',
            'prix' => 'prix',
            'categorie_id' => 'catégorie',
            'niveau' => 'niveau',
        ];
    }

    /**
     * Préparer les données pour validation
     */
    protected function prepareForValidation(): void
    {
        // Valeurs par défaut
        $this->merge([
            'est_publiee' => $this->boolean('est_publiee', false),
            'est_featured' => $this->boolean('est_featured', false),
            'prix' => $this->input('prix', 0),
            'badge' => $this->input('badge', 'FREE'),
        ]);
    }
}
