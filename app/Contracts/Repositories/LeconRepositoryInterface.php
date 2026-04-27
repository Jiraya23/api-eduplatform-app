<?php

declare(strict_types=1);

namespace App\Contracts\Repositories;

use App\Models\Lecon;
use Illuminate\Database\Eloquent\Collection;

interface LeconRepositoryInterface
{
    /**
     * Récupérer toutes les leçons d'un module
     */
    public function getByModule(int $moduleId): Collection;

    /**
     * Trouver une leçon par ID avec relations
     */
    public function findById(int $id, array $relations = []): ?Lecon;

    /**
     * Créer une leçon
     */
    public function create(array $data): Lecon;

    /**
     * Mettre à jour une leçon
     */
    public function update(int $id, array $data): Lecon;

    /**
     * Supprimer une leçon
     */
    public function delete(int $id): bool;

    /**
     * Récupérer la leçon suivante
     */
    public function getNextLesson(int $currentLessonId): ?Lecon;

    /**
     * Récupérer la leçon précédente
     */
    public function getPreviousLesson(int $currentLessonId): ?Lecon;

    /**
     * Marquer une leçon comme publiée
     */
    public function publish(int $id): Lecon;

    /**
     * Marquer une leçon comme brouillon
     */
    public function unpublish(int $id): Lecon;
}
