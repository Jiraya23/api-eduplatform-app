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
        // Construire l'URL complète pour la vidéo (avec gestion des chemins malformés)
        $videoUrl = $this->buildResourceUrl($this->url_video);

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
                'url' => $this->buildResourceUrl($r->url),
                'type' => $r->type,
                'size' => 'PDF', // Valeur par défaut, à améliorer si besoin
            ])),
            'resources' => $this->whenLoaded('ressources', fn() => $this->ressources->map(fn($r) => [
                'id' => $r->id,
                'title' => $r->nom,
                'url' => $this->buildResourceUrl($r->url),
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

    /**
     * Construire l'URL de la ressource via l'endpoint /api/files
     */
    private function buildResourceUrl(?string $url): ?string
    {
        if (!$url) {
            return null;
        }

        // Logger le chemin d'entrée
        \Log::debug('buildResourceUrl input', ['url' => $url]);

        // Détecter les URLs malformées contenant un chemin absolu Windows/Unix après http://
        // Ex: http://localhost:8000/c:\projet-formation\...\storage\app\public\videos\file.mp4
        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
            $parsed = parse_url($url);
            $path = $parsed['path'] ?? '';

            // Si le chemin contient un chemin absolu du système de fichiers
            if (str_contains($path, 'storage/app/public/') || str_contains($path, 'storage\\app\\public\\')) {
                $normalizedPath = str_replace('\\', '/', $path);
                $pos = strpos($normalizedPath, 'storage/app/public/');
                if ($pos !== false) {
                    $filePath = substr($normalizedPath, $pos + strlen('storage/app/public/'));
                    return url("/api/files/{$filePath}");
                }
            }

            // URL normale, retourner telle quelle
            return $url;
        }

        // Convertir les chemins absolus du système de fichiers (Windows/Unix)
        // Ex: C:/projet-formation/api-eduplatform-app/storage/app/public/ressources/file.pdf
        // ou C:\projet-formation\api-eduplatform-app\storage\app\public\ressources\file.pdf
        // ou /var/www/html/storage/app/public/ressources/file.pdf
        
        // Normaliser les séparateurs Windows
        $normalizedUrl = str_replace('\\', '/', $url);
        
        if (str_contains($normalizedUrl, 'storage/app/public/')) {
            // Extraire la partie après storage/app/public/
            $storagePath = 'storage/app/public/';
            $pos = strpos($normalizedUrl, $storagePath);
            if ($pos !== false) {
                $filePath = substr($normalizedUrl, $pos + strlen($storagePath));
                $result = url("/api/files/{$filePath}");
                \Log::debug('buildResourceUrl converted (absolute path)', ['input' => $url, 'output' => $result]);
                return $result;
            }
        }

        // Convertir les chemins de /storage/* vers /api/files/*
        if (str_starts_with($normalizedUrl, '/storage/')) {
            // Extraire le chemin du fichier après /storage/
            $filePath = substr($normalizedUrl, strlen('/storage/'));
            $result = url("/api/files/{$filePath}");
            \Log::debug('buildResourceUrl converted (storage path)', ['input' => $url, 'output' => $result]);
            return $result;
        }

        // Si c'est un chemin relatif, le préfixer avec le domaine
        $result = url($normalizedUrl);
        \Log::debug('buildResourceUrl converted (relative path)', ['input' => $url, 'output' => $result]);
        return $result;
    }
}