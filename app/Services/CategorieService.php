<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Repositories\CategorieRepositoryInterface;
use App\Contracts\Repositories\FormationRepositoryInterface;
use App\Models\BaseEntity;
use App\Models\Categorie;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * Categorie Service
 * 
 * SRP: Logique métier catégories
 */
final readonly class CategorieService
{
    public function __construct(
        private CategorieRepositoryInterface $categorieRepository,
        private FormationRepositoryInterface $formationRepository
    ) {}

    /**
     * Récupérer toutes les catégories actives
     */
    public function getAllActive(): Collection
    {
        return $this->categorieRepository->getAllActive();
    }

    /**
     * Récupérer les formations d'une catégorie
     */
    public function getFormationsByCategorie(int $categorieId, int $perPage = 9): LengthAwarePaginator
    {
        return $this->formationRepository->getByCategorie($categorieId, $perPage);
    }

    /**
     * Créer une catégorie
     */
    public function create(array $data): Categorie
    {
        // Créer le base_entity pour JTI
        $baseEntity = BaseEntity::create([
            'entity_type' => 'categorie',
            'is_active' => true,
        ]);
        
        // Ajouter base_entity_id aux données
        $data['base_entity_id'] = $baseEntity->id;
        
        return $this->categorieRepository->create($data);
    }

    /**
     * Mettre à jour une catégorie
     */
    public function update(int $id, array $data): Categorie
    {
        return $this->categorieRepository->update($id, $data);
    }

    /**
     * Supprimer une catégorie
     */
    public function delete(int $id): bool
    {
        return $this->categorieRepository->delete($id);
    }
}
