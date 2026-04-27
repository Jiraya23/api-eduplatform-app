<?php

declare(strict_types=1);

namespace App\Contracts\Repositories;

use App\Models\Inscription;
use Illuminate\Database\Eloquent\Collection;

interface InscriptionRepositoryInterface
{
    /**
     * Inscrire un apprenant à une formation
     */
    public function subscribe(int $userId, int $formationId): Inscription;

    /**
     * Désinscrire un apprenant
     */
    public function unsubscribe(int $userId, int $formationId): bool;

    /**
     * Vérifier si un utilisateur est inscrit
     */
    public function isSubscribed(int $userId, int $formationId): bool;

    /**
     * Récupérer les inscriptions d'un utilisateur
     */
    public function getByUser(int $userId): Collection;

    /**
     * Récupérer les inscriptions d'une formation
     */
    public function getByFormation(int $formationId): Collection;

    /**
     * Mettre à jour la progression
     */
    public function updateProgress(int $inscriptionId, float $percentage): void;

    /**
     * Trouver une inscription par ID
     */
    public function findById(int $id): ?Inscription;
}
