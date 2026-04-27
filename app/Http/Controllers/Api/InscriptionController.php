<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Inscription\EnrollRequest;
use App\Http\Resources\FormationResource;
use App\Http\Resources\InscriptionResource;
use App\Services\InscriptionService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

/**
 * Inscription Controller
 * 
 * SOLID:
 * - SRP: Endpoints inscription uniquement
 * - Validation via EnrollRequest (séparée)
 * - Réponses standardisées via ApiResponse trait
 */
final class InscriptionController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly InscriptionService $inscriptionService
    ) {}

    /**
     * POST /api/inscriptions
     * Inscription à une formation
     * 
     * Validation: EnrollRequest
     * - formation_id: requis, existe
     * - agree_terms: requis, accepted
     */
    public function store(EnrollRequest $request): JsonResponse
    {
        try {
            $inscription = $this->inscriptionService->enrollUser(
                $request->getUserId(),
                $request->getFormationId()
            );

            return $this->createdResponse(
                new InscriptionResource($inscription),
                'Inscription réussie'
            );

        } catch (\RuntimeException $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    /**
     * GET /api/me/formations
     * Mes formations inscrites
     */
    public function myFormations(): JsonResponse
    {
        $userId = request()->user()->id;
        
        $formations = $this->inscriptionService->getUserFormations($userId);

        return $this->successResponse(
            InscriptionResource::collection($formations),
            'Formations inscrites récupérées'
        );
    }

    /**
     * GET /api/me/stats
     * Statistiques de progression
     */
    public function myStats(): JsonResponse
    {
        $userId = request()->user()->id;
        
        $stats = $this->inscriptionService->getUserStats($userId);

        return $this->successResponse($stats, 'Statistiques récupérées');
    }

    /**
     * DELETE /api/inscriptions/{formationId}
     * Se désinscrire
     */
    public function destroy(int $formationId): JsonResponse
    {
        $userId = request()->user()->id;
        
        try {
            $this->inscriptionService->unenrollUser($userId, $formationId);

            return $this->successResponse(message: 'Désinscription réussie');

        } catch (\RuntimeException $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    /**
     * GET /api/admin/formations/{formationId}/inscriptions
     * Liste des inscriptions d'une formation (admin)
     */
    public function byFormation(int $formationId): JsonResponse
    {
        $inscriptions = $this->inscriptionService->getFormationInscriptions($formationId);

        return $this->successResponse($inscriptions, 'Inscriptions récupérées');
    }
}
