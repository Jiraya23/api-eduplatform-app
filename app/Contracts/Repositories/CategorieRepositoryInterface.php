<?php

declare(strict_types=1);

namespace App\Contracts\Repositories;

use App\Models\Categorie;
use Illuminate\Database\Eloquent\Collection;

interface CategorieRepositoryInterface
{
    /**
     * Récupérer toutes les catégories actives
     */
    public function getAllActive(): Collection;

    /**
     * Trouver une catégorie par ID
     */
    public function findById(int $id): ?Categorie;

    /**
     * Trouver une catégorie par slug
     */
    public function findBySlug(string $slug): ?Categorie;

    /**
     * Créer une catégorie
     */
    public function create(array $data): Categorie;

    /**
     * Mettre à jour une catégorie
     */
    public function update(int $id, array $data): Categorie;

    /**
     * Supprimer une catégorie
     */
    public function delete(int $id): bool;

    /**
     * Récupérer les catégories avec le nombre de formations
     */
    public function getWithFormationsCount(): Collection;
}
