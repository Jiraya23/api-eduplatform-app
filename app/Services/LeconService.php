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

        $lecon->completed = $inscription
            ? \App\Models\Progression_Lecon::where('inscription_id', $inscription->id)
                ->where('lecon_id', $leconId)
                ->where('est_terminee', true)
                ->exists()
            : false;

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

        // Créer ou mettre à jour la progression de la leçon
        $progression = \App\Models\Progression_Lecon::where('inscription_id', $inscription->id)
            ->where('lecon_id', $leconId)
            ->first();

        if (!$progression) {
            $baseEntity = \App\Models\BaseEntity::create([
                'entity_type' => 'progression_lecon',
                'is_active'   => true,
            ]);

            \App\Models\Progression_Lecon::create([
                'base_entity_id'           => $baseEntity->id,
                'inscription_id'           => $inscription->id,
                'lecon_id'                 => $leconId,
                'pourcentage'              => 100,
                'est_terminee'             => true,
                'date_derniere_mise_a_jour'=> now(),
            ]);
        } else {
            $progression->update([
                'pourcentage'              => 100,
                'est_terminee'             => true,
                'date_derniere_mise_a_jour'=> now(),
            ]);
        }

        // Recalcule le % global de l'inscription
        $totalLecons    = \App\Models\Lecon::whereHas('module', fn($q) => $q->where('formation_id', $formationId))->count();
        $terminees      = \App\Models\Progression_Lecon::where('inscription_id', $inscription->id)->where('est_terminee', true)->count();
        $pourcentage    = $totalLecons > 0 ? round(($terminees / $totalLecons) * 100, 2) : 0;

        $inscription->update([
            'completion_pourcentage'   => $pourcentage,
            'date_derniere_activite'   => now(),
        ]);
    }
}
