<?php

declare(strict_types=1);

namespace App\Contracts\Repositories;

use App\Models\Formation;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface FormationRepositoryInterface
{
    /**
     * Récupérer toutes les formations paginées
     */
    public function getAllPaginated(int $perPage = 10): LengthAwarePaginator;

    /**
     * Récupérer les formations publiées
     */
    public function getPublished(int $perPage = 10, array $filters = []): LengthAwarePaginator;

    /**
     * Récupérer les formations en vedette
     */
    public function getFeatured(int $limit = 6): Collection;

    /**
     * Trouver une formation par ID avec relations
     */
    public function findById(int $id, array $relations = []): ?Formation;

    /**
     * Trouver une formation par slug
     */
    public function findBySlug(string $slug): ?Formation;

    /**
     * Créer une formation
     */
    public function create(array $data): Formation;

    /**
     * Mettre à jour une formation
     */
    public function update(int $id, array $data): Formation;

    /**
     * Supprimer une formation
     */
    public function delete(int $id): bool;

    /**
     * Rechercher des formations
     */
    public function search(string $query, ?int $categorieId = null): Collection;

    /**
     * Récupérer les formations d'une catégorie
     */
    public function getByCategorie(int $categorieId, int $perPage = 10): LengthAwarePaginator;
}
