<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Lecon Resource
 */
final class LeconResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // Construire l'URL complète pour la vidéo
        $videoUrl = $this->url_video;
        if ($videoUrl && !str_starts_with((string) $videoUrl, 'http')) {
            $videoUrl = url($videoUrl);
        }

        $description = $this->contenu_texte ?? '';
        $durationMinutes = $this->resolveDurationMinutes();

        return [
            'id' => $this->id,
            'module_id' => $this->module_id,
            'titre' => $this->titre,
            'title' => $this->titre,
            'description' => $description,
            'duree' => $durationMinutes,
            'duree_minutes' => $durationMinutes,
            'duree_affichage' => $this->duree_affichage,
            'status' => $this->status,
            'est_publiee' => $this->status === 'published',
            'video_url' => $videoUrl,
            'videoUrl' => $videoUrl,
            'contenu' => $description,
            'content' => $description,
            'type_contenu' => $this->type_contenu,
            'ordre' => $this->ordre,
            'est_gratuit' => $this->est_gratuit,
            'module' => $this->whenLoaded('module', fn() => [
                'id' => $this->module->id,
                'titre' => $this->module->titre,
                'title' => $this->module->titre,
                'formation_id' => $this->module->formation_id,
            ]),
            'quiz' => new QuizResource($this->whenLoaded('quiz')),
            'ressources' => $this->whenLoaded('ressources', fn() => $this->ressources->map(fn($r) => [
                'id' => $r->id,
                'nom' => $r->nom,
                'title' => $r->nom, // Pour compatibilité frontend
                'url' => $r->url && !str_starts_with($r->url, 'http') ? url($r->url) : $r->url,
                'type' => $r->type,
                'size' => 'PDF', // Valeur par défaut, à améliorer si besoin
            ])),
            'resources' => $this->whenLoaded('ressources', fn() => $this->ressources->map(fn($r) => [
                'id' => $r->id,
                'title' => $r->nom,
                'url' => $r->url && !str_starts_with($r->url, 'http') ? url($r->url) : $r->url,
                'type' => $r->type,
                'size' => 'PDF',
            ])),
            'completed' => $this->when(isset($this->completed), $this->completed),
            'next_lecon_id' => $this->when(isset($this->next_lecon_id), $this->next_lecon_id),
            'previous_lecon_id' => $this->when(isset($this->previous_lecon_id), $this->previous_lecon_id),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }

    private function resolveDurationMinutes(): int
    {
        if ($this->duree_video_secondes !== null) {
            return (int) ceil($this->duree_video_secondes / 60);
        }

        if (is_string($this->duree_affichage) && preg_match('/^(?:(\d+):)?(\d{1,2})$/', $this->duree_affichage, $matches)) {
            $hours = isset($matches[1]) ? (int) $matches[1] : 0;
            $minutes = (int) $matches[2];
            return $hours * 60 + $minutes;
        }

        if (is_numeric($this->duree_affichage)) {
            return (int) $this->duree_affichage;
        }

        return 0;
    }
}
