<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Contracts\Repositories\InscriptionRepositoryInterface;
use App\Models\BaseEntity;
use App\Models\Inscription;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

final class InscriptionRepository implements InscriptionRepositoryInterface
{
    public function __construct(
        private readonly Inscription $model
    ) {}

    public function subscribe(int $userId, int $formationId): Inscription
    {
        // Vérifier si déjà inscrit
        if ($this->isSubscribed($userId, $formationId)) {
            throw new \RuntimeException("Déjà inscrit à cette formation");
        }
        
        $baseEntity = BaseEntity::create([
            'entity_type' => 'inscription',
            'is_active' => true,
        ]);

        return $this->model->create([
            'base_entity_id' => $baseEntity->id,
            'user_id' => $userId,
            'formation_id' => $formationId,
            'date_inscription' => now(),
            'completion_pourcentage' => 0,
        ]);
    }

    public function unsubscribe(int $userId, int $formationId): bool
    {
        $inscription = $this->model
            ->where('user_id', $userId)
            ->where('formation_id', $formationId)
            ->first();
        
        if (!$inscription) {
            return false;
        }
        
        return $inscription->delete();
    }

    public function isSubscribed(int $userId, int $formationId): bool
    {
        return $this->model
            ->where('user_id', $userId)
            ->where('formation_id', $formationId)
            ->exists();
    }

    public function getByUser(int $userId): Collection
    {
        return $this->model
            ->where('user_id', $userId)
            ->with(['formation.categorie'])
            ->get();
    }

    public function getByFormation(int $formationId): Collection
    {
        return $this->model
            ->where('formation_id', $formationId)
            ->with(['user'])
            ->get();
    }

    public function updateProgress(int $inscriptionId, float $percentage): void
    {
        $inscription = $this->model->find($inscriptionId);
        
        if (!$inscription) {
            throw new ModelNotFoundException("Inscription #{$inscriptionId} non trouvée");
        }
        
        $inscription->update([
            'completion_pourcentage' => $percentage,
            'date_derniere_activite' => now(),
        ]);
    }

    public function findById(int $id): ?Inscription
    {
        return $this->model
            ->with(['user', 'formation', 'progressions'])
            ->find($id);
    }
}
