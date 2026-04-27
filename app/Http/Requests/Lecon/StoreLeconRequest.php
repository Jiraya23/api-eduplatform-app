<?php

declare(strict_types=1);

namespace App\Http\Requests\Lecon;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Store Leçon Request
 * 
 * SRP: Validation création leçon
 * Gère contenu structuré (JSON)
 */
final class StoreLeconRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') || 
               $this->user()?->hasRole('super_admin') ||
               $this->user()?->hasRole('formateur');
    }

    public function rules(): array
    {
        return [
            'module_id' => ['required', 'integer', 'exists:modules,id'],
            'titre' => ['required', 'string', 'max:255', 'min:3'],
            'contenu_texte' => ['nullable', 'string'],
            'contenu_sections' => ['nullable', 'array'],
            'contenu_sections.*.number' => ['required_with:contenu_sections', 'string'],
            'contenu_sections.*.title' => ['required_with:contenu_sections', 'string', 'max:200'],
            'contenu_sections.*.content' => ['required_with:contenu_sections', 'string'],
            'key_principles' => ['nullable', 'array'],
            'key_principles.*.title' => ['required_with:key_principles', 'string', 'max:100'],
            'key_principles.*.description' => ['required_with:key_principles', 'string'],
            'key_takeaway' => ['nullable', 'string', 'max:500'],
            'url_video' => ['nullable', 'url', 'max:500'],
            'duree_affichage' => ['nullable', 'string', 'regex:/^\d{1,2}:\d{2}$/'],
            'duree_video_secondes' => ['nullable', 'integer', 'min:0'],
            'ordre' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:draft,published'],
        ];
    }

    public function messages(): array
    {
        return [
            'titre.required' => 'Le titre de la leçon est obligatoire',
            'titre.min' => 'Titre trop court',
            'module_id.exists' => 'Module non trouvé',
            'url_video.url' => 'URL vidéo invalide',
            'duree_affichage.regex' => 'Format durée invalide (ex: 15:32)',
            'status.in' => 'Status invalide (draft ou published)',
        ];
    }

    /**
     * Préparer les données
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'status' => $this->input('status', 'draft'),
            'ordre' => $this->input('ordre', 0),
        ]);
    }

    /**
     * Formater les données JSON
     */
    public function getLeconData(): array
    {
        return [
            'module_id' => $this->input('module_id'),
            'titre' => $this->input('titre'),
            'contenu_texte' => $this->input('contenu_texte'),
            'contenu_sections' => $this->input('contenu_sections'),
            'key_principles' => $this->input('key_principles'),
            'key_takeaway' => $this->input('key_takeaway'),
            'url_video' => $this->input('url_video'),
            'duree_affichage' => $this->input('duree_affichage'),
            'duree_video_secondes' => $this->input('duree_video_secondes'),
            'ordre' => $this->input('ordre'),
            'status' => $this->input('status'),
        ];
    }
}
