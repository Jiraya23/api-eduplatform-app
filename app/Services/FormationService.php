<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Repositories\FormationRepositoryInterface;
use App\Contracts\Repositories\InscriptionRepositoryInterface;
use App\Models\BaseEntity;
use App\Models\Formation;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * Formation Service
 * 
 * Contient la logique métier complexe liée aux formations.
 * Utilise les repositories via leurs interfaces (DIP).
 * 
 * SOLID Principles:
 * - SRP: Gère uniquement la logique formation
 * - DIP: Dépend des interfaces, pas des implémentations
 */
final readonly class FormationService
{
    public function __construct(
        private FormationRepositoryInterface $formationRepository,
        private InscriptionRepositoryInterface $inscriptionRepository
    ) {}

    /**
     * Récupérer les formations pour le catalogue public
     */
    public function getCatalogue(int $perPage = 9, array $filters = []): LengthAwarePaginator
    {
        return $this->formationRepository->getPublished($perPage, $filters);
    }

    /**
     * Récupérer les formations en vedette (page d'accueil)
     */
    public function getFeaturedFormations(int $limit = 6): Collection
    {
        return $this->formationRepository->getFeatured($limit);
    }

    /**
     * Récupérer le détail complet d'une formation
     * Avec curriculum (modules + leçons)
     */
    public function getFormationDetail(int $id): ?Formation
    {
        return $this->formationRepository->findById($id, [
            'categorie',
            'modules.lecons.ressources',
            'modules.lecons.quiz.questions.reponses',
            'baseEntity'
        ]);
    }

    /**
     * Rechercher des formations avec filtres
     */
    public function searchFormations(string $query, ?int $categorieId = null): Collection
    {
        return $this->formationRepository->search($query, $categorieId);
    }

    /**
     * Vérifier si un utilisateur peut accéder à une formation
     */
    public function canAccessFormation(int $userId, int $formationId): bool
    {
        // Vérifier l'inscription
        return $this->inscriptionRepository->isSubscribed($userId, $formationId);
    }

    /**
     * Inscrire un utilisateur à une formation
     * 
     * @throws \RuntimeException Si déjà inscrit
     */
    public function enrollUser(int $userId, int $formationId): void
    {
        $formation = $this->formationRepository->findById($formationId);
        
        if (!$formation) {
            throw new \RuntimeException('Formation non trouvée');
        }
        
        if (!$formation->est_publiee) {
            throw new \RuntimeException('Formation non publiée');
        }
        
        // Créer l'inscription
        $this->inscriptionRepository->subscribe($userId, $formationId);
    }

    /**
     * Récupérer les formations d'une catégorie
     */
    public function getByCategorie(int $categorieId, int $perPage = 9): LengthAwarePaginator
    {
        return $this->formationRepository->getByCategorie($categorieId, $perPage);
    }

    // ============================================================
    // ADMIN METHODS
    // ============================================================

    /**
     * Récupérer toutes les formations pour l'admin (paginé)
     */
    public function getAllPaginated(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        return $this->formationRepository->getAllPaginated($perPage);
    }

    /**
     * Créer une formation (admin)
     */
    public function createFormation(array $data): Formation
    {
        $baseEntity = BaseEntity::create([
            'entity_type' => 'formation',
            'is_active' => true,
        ]);

        $data['base_entity_id'] = $baseEntity->id;

        return $this->formationRepository->create($data);
    }

    /**
     * Mettre à jour une formation (admin)
     */
    public function updateFormation(int $id, array $data): Formation
    {
        return $this->formationRepository->update($id, $data);
    }

    /**
     * Supprimer une formation (admin)
     */
    public function deleteFormation(int $id): bool
    {
        return $this->formationRepository->delete($id);
    }

    /**
     * Publier une formation (admin)
     */
    public function publishFormation(int $id): Formation
    {
        return $this->formationRepository->update($id, ['est_publiee' => true]);
    }

    /**
     * Dépublier une formation (admin)
     */
    public function unpublishFormation(int $id): Formation
    {
        return $this->formationRepository->update($id, ['est_publiee' => false]);
    }
}
