<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Repositories\LeconRepositoryInterface;
use App\Contracts\Repositories\InscriptionRepositoryInterface;
use App\Models\Lecon;

/**
 * Leçon Service
 * 
 * Gère la logique métier des leçons et de la progression.
 * 
 * SOLID:
 * - SRP: Logique leçon uniquement
 * - DIP: Injecte les repositories via interfaces
 */
final readonly class LeconService
{
    public function __construct(
        private LeconRepositoryInterface $leconRepository,
        private InscriptionRepositoryInterface $inscriptionRepository,
    ) {}

    /**
     * Récupérer une leçon avec vérification d'accès
     * 
     * @throws \RuntimeException Si l'utilisateur n'a pas accès
     */
    public function getLeconForUser(int $leconId, int $userId): ?Lecon
    {
        $lecon = $this->leconRepository->findById($leconId, [
            'module.formation',
            'ressources',
            'quiz.questions.reponses',
        ]);
        
        if (!$lecon) {
            return null;
        }
        
        // Vérifier l'accès
        $formationId = $lecon->module->formation_id;
        
        if (!$this->inscriptionRepository->isSubscribed($userId, $formationId)) {
            throw new \RuntimeException('Accès non autorisé : inscription requise');
        }
        
        return $lecon;
    }

    /**
     * Naviguer vers la leçon suivante
     */
    public function getNextLecon(int $currentLeconId): ?Lecon
    {
        return $this->leconRepository->getNextLesson($currentLeconId);
    }

    /**
     * Naviguer vers la leçon précédente
     */
    public function getPreviousLecon(int $currentLeconId): ?Lecon
    {
        return $this->leconRepository->getPreviousLesson($currentLeconId);
    }

    /**
     * Marquer une leçon comme complétée
     * Met à jour aussi la progression globale
     */
    public function completeLecon(int $leconId, int $userId): void
    {
        $lecon = $this->leconRepository->findById($leconId);
        
        if (!$lecon) {
            throw new \RuntimeException('Leçon non trouvée');
        }
        
        // Vérifier l'accès
        $formationId = $lecon->module->formation_id;
        
        if (!$this->inscriptionRepository->isSubscribed($userId, $formationId)) {
            throw new \RuntimeException('Inscription requise');
        }
        
        // TODO: Créer/mettre à jour la ProgressionLecon
        // TODO: Recalculer le % de completion de l'inscription
    }
}
