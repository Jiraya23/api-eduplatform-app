<?php

declare(strict_types=1);

namespace App\Contracts\Repositories;

use App\Models\Module;
use Illuminate\Database\Eloquent\Collection;

interface ModuleRepositoryInterface
{
    /**
     * Récupérer tous les modules d'une formation (avec leçons)
     */
    public function getByFormation(int $formationId): Collection;

    /**
     * Trouver un module par ID avec relations
     */
    public function findById(int $id, array $relations = []): ?Module;

    /**
     * Créer un module
     */
    public function create(array $data): Module;

    /**
     * Mettre à jour un module
     */
    public function update(int $id, array $data): Module;

    /**
     * Supprimer un module
     */
    public function delete(int $id): bool;

    /**
     * Réordonner les modules d'une formation
     * $order = [['id' => 1, 'ordre' => 0], ['id' => 2, 'ordre' => 1], ...]
     */
    public function reorder(array $order): void;
}
