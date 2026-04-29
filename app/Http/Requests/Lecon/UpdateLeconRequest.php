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
            'description'                  => ['sometimes', 'nullable', 'string'], // Alias pour contenu_texte
            'contenu_texte'                => ['sometimes', 'nullable', 'string'],
            'contenu_sections'             => ['sometimes', 'nullable', 'array'],
            'contenu_sections.*.number'    => ['required_with:contenu_sections', 'string'],
            'contenu_sections.*.title'     => ['required_with:contenu_sections', 'string', 'max:200'],
            'contenu_sections.*.content'   => ['required_with:contenu_sections', 'string'],
            'key_principles'               => ['sometimes', 'nullable', 'array'],
            'key_principles.*.title'       => ['required_with:key_principles', 'string', 'max:100'],
            'key_principles.*.description' => ['required_with:key_principles', 'string'],
            'key_takeaway'                 => ['sometimes', 'nullable', 'string', 'max:500'],
            'video_url'                    => ['sometimes', 'nullable', 'string', 'max:1000'], // Alias pour url_video
            'url_video'                    => ['sometimes', 'nullable', 'string', 'max:1000'],
            'duree'                        => ['sometimes', 'nullable', 'integer', 'min:0'], // Alias pour duree_minutes
            'duree_minutes'                => ['sometimes', 'nullable', 'integer', 'min:0'],
            'duree_affichage'              => ['sometimes', 'nullable', 'string', 'regex:/^\d{1,2}:\d{2}$/'],
            'duree_video_secondes'         => ['sometimes', 'nullable', 'integer', 'min:0'],
            'ordre'                        => ['sometimes', 'integer', 'min:0'],
            'status'                       => ['sometimes', 'in:draft,published'],
            'est_publiee'                  => ['sometimes', 'boolean'], // Alias pour status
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
        // Mapper les champs frontend vers les champs base de données
        $data = [];

        if ($this->has('titre'))              $data['titre']                = $this->input('titre');
        if ($this->has('description') || $this->has('contenu_texte'))
                                              $data['contenu_texte']        = $this->input('description') ?? $this->input('contenu_texte');
        if ($this->has('contenu_sections'))   $data['contenu_sections']     = $this->input('contenu_sections');
        if ($this->has('key_principles'))     $data['key_principles']       = $this->input('key_principles');
        if ($this->has('key_takeaway'))       $data['key_takeaway']         = $this->input('key_takeaway');
        if ($this->has('video_url') || $this->has('url_video'))
                                              $data['url_video']            = $this->input('video_url') ?? $this->input('url_video');
        if ($this->has('duree_affichage'))    $data['duree_affichage']      = $this->input('duree_affichage');
        if ($this->has('duree_video_secondes')) $data['duree_video_secondes'] = $this->input('duree_video_secondes');
        if ($this->has('ordre'))              $data['ordre']                = $this->input('ordre');
        if ($this->has('status'))             $data['status']               = $this->input('status');

        // Gérer duree_minutes → duree_affichage (conversion minutes → HH:MM)
        $dureeMinutes = $this->input('duree') ?? $this->input('duree_minutes');
        if ($dureeMinutes !== null) {
            $hours = floor($dureeMinutes / 60);
            $mins = $dureeMinutes % 60;
            $data['duree_affichage'] = sprintf('%d:%02d', $hours, $mins);
        }

        // Gérer est_publiee → status
        if ($this->has('est_publiee')) {
            $data['status'] = $this->input('est_publiee') ? 'published' : 'draft';
        }

        return $data;
    }
}
