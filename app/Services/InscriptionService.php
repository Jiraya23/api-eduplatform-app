<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Repositories\InscriptionRepositoryInterface;
use App\Contracts\Repositories\FormationRepositoryInterface;
use App\Contracts\Repositories\UserRepositoryInterface;
use App\Models\Inscription;
use Illuminate\Database\Eloquent\Collection;

/**
 * Inscription Service
 * 
 * Gère la logique métier des inscriptions et de la progression.
 * 
 * SOLID:
 * - SRP: Logique inscription uniquement
 * - DIP: Injecte les repositories via interfaces
 */
final readonly class InscriptionService
{
    public function __construct(
        private InscriptionRepositoryInterface $inscriptionRepository,
        private FormationRepositoryInterface $formationRepository,
        private UserRepositoryInterface $userRepository
    ) {}

    /**
     * Inscrire un utilisateur à une formation
     * 
     * @throws \RuntimeException Si formation non publiée ou déjà inscrit
     */
    public function enrollUser(int $userId, int $formationId): Inscription
    {
        // Vérifier que la formation existe et est publiée
        $formation = $this->formationRepository->findById($formationId);
        
        if (!$formation) {
            throw new \RuntimeException('Formation non trouvée');
        }
        
        if (!$formation->est_publiee) {
            throw new \RuntimeException('Cette formation n\'est pas encore disponible');
        }
        
        // Vérifier que l'utilisateur existe
        $user = $this->userRepository->findById($userId);
        
        if (!$user) {
            throw new \RuntimeException('Utilisateur non trouvé');
        }
        
        // Vérifier si déjà inscrit
        if ($this->inscriptionRepository->isSubscribed($userId, $formationId)) {
            throw new \RuntimeException('Vous êtes déjà inscrit à cette formation');
        }
        
        // Créer l'inscription
        return $this->inscriptionRepository->subscribe($userId, $formationId);
    }

    /**
     * Désinscrire un utilisateur d'une formation
     */
    public function unenrollUser(int $userId, int $formationId): bool
    {
        if (!$this->inscriptionRepository->isSubscribed($userId, $formationId)) {
            throw new \RuntimeException('Vous n\'êtes pas inscrit à cette formation');
        }
        
        return $this->inscriptionRepository->unsubscribe($userId, $formationId);
    }

    /**
     * Récupérer les formations d'un utilisateur
     */
    public function getUserFormations(int $userId): Collection
    {
        return $this->inscriptionRepository->getByUser($userId);
    }

    /**
     * Récupérer les inscriptions d'une formation (pour admin)
     */
    public function getFormationInscriptions(int $formationId): Collection
    {
        return $this->inscriptionRepository->getByFormation($formationId);
    }

    /**
     * Vérifier si un utilisateur a accès à une formation
     */
    public function hasAccess(int $userId, int $formationId): bool
    {
        return $this->inscriptionRepository->isSubscribed($userId, $formationId);
    }

    /**
     * Mettre à jour la progression d'un utilisateur
     * 
     * @throws \RuntimeException Si non inscrit
     */
    public function updateProgress(int $userId, int $formationId, float $percentage): void
    {
        if (!$this->hasAccess($userId, $formationId)) {
            throw new \RuntimeException('Inscription requise pour mettre à jour la progression');
        }
        
        // Récupérer l'inscription
        $inscriptions = $this->inscriptionRepository->getByUser($userId);
        $inscription = $inscriptions->where('formation_id', $formationId)->first();
        
        if (!$inscription) {
            throw new \RuntimeException('Inscription non trouvée');
        }
        
        $this->inscriptionRepository->updateProgress($inscription->id, $percentage);
    }

    /**
     * Récupérer les statistiques d'un utilisateur
     */
    public function getUserStats(int $userId): array
    {
        $inscriptions = $this->inscriptionRepository->getByUser($userId);
        
        $total = $inscriptions->count();
        $completed = $inscriptions->where('completion_pourcentage', 100)->count();
        $inProgress = $inscriptions->where('completion_pourcentage', '>', 0)
                                    ->where('completion_pourcentage', '<', 100)
                                    ->count();
        
        $averageProgress = $total > 0 
            ? round($inscriptions->avg('completion_pourcentage'), 2) 
            : 0;
        
        return [
            'total_formations' => $total,
            'completed' => $completed,
            'in_progress' => $inProgress,
            'average_progress' => $averageProgress,
            'certificates_earned' => $completed, // Simplifié
        ];
    }

    /**
     * Récupérer le détail d'une inscription avec progression
     */
    public function getInscriptionDetail(int $inscriptionId): ?Inscription
    {
        return $this->inscriptionRepository->findById($inscriptionId);
    }

    /**
     * Reprendre une formation (dernière activité)
     */
    public function resumeFormation(int $userId, int $formationId): array
    {
        if (!$this->hasAccess($userId, $formationId)) {
            throw new \RuntimeException('Inscription requise');
        }
        
        $inscriptions = $this->inscriptionRepository->getByUser($userId);
        $inscription = $inscriptions->where('formation_id', $formationId)->first();
        
        if (!$inscription) {
            throw new \RuntimeException('Inscription non trouvée');
        }
        
        // Trouver la prochaine leçon à compléter
        // TODO: Logique pour trouver la dernière leçon vue
        
        return [
            'inscription' => $inscription,
            'progress_percentage' => $inscription->completion_pourcentage,
            'can_resume' => $inscription->completion_pourcentage < 100,
            'last_activity' => $inscription->date_derniere_activite,
        ];
    }
}
