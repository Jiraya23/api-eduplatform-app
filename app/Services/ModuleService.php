<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Repositories\ModuleRepositoryInterface;
use App\Contracts\Repositories\FormationRepositoryInterface;
use App\Models\BaseEntity;
use App\Models\Module;
use Illuminate\Database\Eloquent\Collection;

/**
 * Module Service
 *
 * Logique métier des modules de formation (admin).
 *
 * SOLID:
 * - SRP: Logique module uniquement
 * - DIP: Dépend des interfaces, pas des implémentations
 */
final readonly class ModuleService
{
    public function __construct(
        private ModuleRepositoryInterface $moduleRepository,
        private FormationRepositoryInterface $formationRepository,
    ) {}

    /**
     * Récupérer tous les modules d'une formation avec leurs leçons
     */
    public function getByFormation(int $formationId): Collection
    {
        return $this->moduleRepository->getByFormation($formationId);
    }

    /**
     * Créer un module pour une formation (admin)
     *
     * @throws \RuntimeException Si formation non trouvée
     */
    public function createModule(int $formationId, array $data): Module
    {
        $formation = $this->formationRepository->findById($formationId);

        if (!$formation) {
            throw new \RuntimeException('Formation non trouvée');
        }

        $baseEntity = BaseEntity::create([
            'entity_type' => 'module',
            'is_active'   => true,
        ]);

        $data['formation_id']   = $formationId;
        $data['base_entity_id'] = $baseEntity->id;

        // Auto-incrémenter l'ordre si non fourni
        if (!isset($data['ordre'])) {
            $count = $this->moduleRepository->getByFormation($formationId)->count();
            $data['ordre'] = $count;
        }

        return $this->moduleRepository->create($data);
    }

    /**
     * Mettre à jour un module (admin)
     *
     * @throws \RuntimeException Si module non trouvé
     */
    public function updateModule(int $id, array $data): Module
    {
        $module = $this->moduleRepository->findById($id);

        if (!$module) {
            throw new \RuntimeException('Module non trouvé');
        }

        return $this->moduleRepository->update($id, $data);
    }

    /**
     * Supprimer un module (admin)
     * Supprime aussi les leçons enfants (cascade via DB)
     */
    public function deleteModule(int $id): bool
    {
        $module = $this->moduleRepository->findById($id);

        if (!$module) {
            throw new \RuntimeException('Module non trouvé');
        }

        return $this->moduleRepository->delete($id);
    }

    /**
     * Réordonner les modules d'une formation
     *
     * @param array $order [['id' => 1, 'ordre' => 0], ...]
     */
    public function reorderModules(array $order): void
    {
        $this->moduleRepository->reorder($order);
    }
}
