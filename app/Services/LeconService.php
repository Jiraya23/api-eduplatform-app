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

        // Attacher la leçon suivante et précédente
        $next = $lecon->nextLesson();
        $prev = $lecon->prevLesson();
        $lecon->next_lecon_id     = $next?->id;
        $lecon->previous_lecon_id = $prev?->id;

        // Vérifier si la leçon est terminée
        $inscription = \App\Models\Inscription::where('user_id', $userId)
            ->where('formation_id', $formationId)
            ->first();

        // Progression désactivée pour l'instant
        $lecon->completed = false;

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
        $lecon = $this->leconRepository->findById($leconId, ['module']);

        if (!$lecon) {
            throw new \RuntimeException('Leçon non trouvée');
        }

        $formationId = $lecon->module->formation_id;

        if (!$this->inscriptionRepository->isSubscribed($userId, $formationId)) {
            throw new \RuntimeException('Inscription requise');
        }

        // Récupérer l'inscription
        $inscription = \App\Models\Inscription::where('user_id', $userId)
            ->where('formation_id', $formationId)
            ->first();

        if (!$inscription) {
            throw new \RuntimeException('Inscription introuvable');
        }

        // Progression désactivée pour l'instant - juste met à jour la date
        $inscription->update([
            'date_derniere_activite'   => now(),
        ]);
    }
}
