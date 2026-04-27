<?php

declare(strict_types=1);

namespace App\Http\Requests\Lecon;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Update Leçon Request
 *
 * SRP: Validation mise à jour d'une leçon uniquement.
 * Tous les champs sont optionnels (sometimes).
 */
final class UpdateLeconRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('super_admin')
            || $this->user()?->hasRole('admin');
    }

    public function rules(): array
    {
        return [
            'titre'                        => ['sometimes', 'string', 'min:3', 'max:255'],
            'contenu_texte'                => ['sometimes', 'nullable', 'string'],
            'contenu_sections'             => ['sometimes', 'nullable', 'array'],
            'contenu_sections.*.number'    => ['required_with:contenu_sections', 'string'],
            'contenu_sections.*.title'     => ['required_with:contenu_sections', 'string', 'max:200'],
            'contenu_sections.*.content'   => ['required_with:contenu_sections', 'string'],
            'key_principles'               => ['sometimes', 'nullable', 'array'],
            'key_principles.*.title'       => ['required_with:key_principles', 'string', 'max:100'],
            'key_principles.*.description' => ['required_with:key_principles', 'string'],
            'key_takeaway'                 => ['sometimes', 'nullable', 'string', 'max:500'],
            'url_video'                    => ['sometimes', 'nullable', 'url', 'max:500'],
            'duree_affichage'              => ['sometimes', 'nullable', 'string', 'regex:/^\d{1,2}:\d{2}$/'],
            'duree_video_secondes'         => ['sometimes', 'nullable', 'integer', 'min:0'],
            'ordre'                        => ['sometimes', 'integer', 'min:0'],
            'status'                       => ['sometimes', 'in:draft,published'],
        ];
    }

    public function messages(): array
    {
        return [
            'titre.min'               => 'Titre trop court (min 3 caractères)',
            'url_video.url'           => 'URL vidéo invalide',
            'duree_affichage.regex'   => 'Format durée invalide (ex: 15:32)',
            'status.in'               => 'Status invalide (draft ou published)',
        ];
    }

    public function getLeconData(): array
    {
        return array_filter([
            'titre'                => $this->input('titre'),
            'contenu_texte'        => $this->input('contenu_texte'),
            'contenu_sections'     => $this->input('contenu_sections'),
            'key_principles'       => $this->input('key_principles'),
            'key_takeaway'         => $this->input('key_takeaway'),
            'url_video'            => $this->input('url_video'),
            'duree_affichage'      => $this->input('duree_affichage'),
            'duree_video_secondes' => $this->input('duree_video_secondes'),
            'ordre'                => $this->input('ordre'),
            'status'               => $this->input('status'),
        ], fn ($v) => $v !== null);
    }
}
