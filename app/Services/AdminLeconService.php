<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Repositories\LeconRepositoryInterface;
use App\Contracts\Repositories\ModuleRepositoryInterface;
use App\Models\BaseEntity;
use App\Models\Lecon;
use Illuminate\Database\Eloquent\Collection;

/**
 * Admin Leçon Service
 *
 * Logique métier d'administration des leçons (CRUD + publication).
 * Séparé de LeconService (apprenant) — SRP strict.
 *
 * SOLID:
 * - SRP: Opérations admin uniquement
 * - DIP: Dépend des interfaces, pas des implémentations
 */
final readonly class AdminLeconService
{
    public function __construct(
        private LeconRepositoryInterface $leconRepository,
        private ModuleRepositoryInterface $moduleRepository,
    ) {}

    /**
     * Récupérer une leçon par ID (admin)
     *
     * @throws \RuntimeException Si leçon non trouvée
     */
    public function getLecon(int $id): Lecon
    {
        $lecon = $this->leconRepository->findById($id);

        if (!$lecon) {
            throw new \RuntimeException('Leçon non trouvée');
        }

        return $lecon;
    }

    /**
     * Récupérer toutes les leçons d'un module (admin — tous statuts)
     *
     * @throws \RuntimeException Si module non trouvé
     */
    public function getByModule(int $moduleId): Collection
    {
        $module = $this->moduleRepository->findById($moduleId);

        if (!$module) {
            throw new \RuntimeException('Module non trouvé');
        }

        return $this->leconRepository->getByModule($moduleId);
    }

    /**
     * Créer une leçon dans un module (admin)
     *
     * @throws \RuntimeException Si module non trouvé
     */
    public function createLecon(int $moduleId, array $data): Lecon
    {
        $module = $this->moduleRepository->findById($moduleId);

        if (!$module) {
            throw new \RuntimeException('Module non trouvé');
        }

        $baseEntity = BaseEntity::create([
            'entity_type' => 'lecon',
            'is_active'   => true,
        ]);

        $data['module_id']      = $moduleId;
        $data['base_entity_id'] = $baseEntity->id;

        // Auto-ordre si non fourni
        if (!isset($data['ordre'])) {
            $count = $this->leconRepository->getByModule($moduleId)->count();
            $data['ordre'] = $count;
        }

        return $this->leconRepository->create($data);
    }

    /**
     * Mettre à jour une leçon (admin)
     *
     * @throws \RuntimeException Si leçon non trouvée
     */
    public function updateLecon(int $id, array $data): Lecon
    {
        $lecon = $this->leconRepository->findById($id);

        if (!$lecon) {
            throw new \RuntimeException('Leçon non trouvée');
        }

        return $this->leconRepository->update($id, $data);
    }

    /**
     * Supprimer une leçon (admin)
     *
     * @throws \RuntimeException Si leçon non trouvée
     */
    public function deleteLecon(int $id): bool
    {
        $lecon = $this->leconRepository->findById($id);

        if (!$lecon) {
            throw new \RuntimeException('Leçon non trouvée');
        }

        return $this->leconRepository->delete($id);
    }

    /**
     * Publier une leçon (admin)
     *
     * @throws \RuntimeException Si leçon non trouvée
     */
    public function publishLecon(int $id): Lecon
    {
        $lecon = $this->leconRepository->findById($id);

        if (!$lecon) {
            throw new \RuntimeException('Leçon non trouvée');
        }

        return $this->leconRepository->publish($id);
    }

    /**
     * Dépublier une leçon (admin)
     *
     * @throws \RuntimeException Si leçon non trouvée
     */
    public function unpublishLecon(int $id): Lecon
    {
        $lecon = $this->leconRepository->findById($id);

        if (!$lecon) {
            throw new \RuntimeException('Leçon non trouvée');
        }

        return $this->leconRepository->unpublish($id);
    }
}
