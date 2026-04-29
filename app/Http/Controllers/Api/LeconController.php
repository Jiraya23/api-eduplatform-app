<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\LeconResource;
use App\Services\LeconService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

/**
 * Lecon Controller
 * 
 * SOLID - SRP: Reçoit requête + retourne réponse uniquement
 * Logique métier déleguée à LeconService
 * Réponses standardisées via ApiResponse trait
 */
final class LeconController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly LeconService $leconService
    ) {}

    /**
     * GET /api/lecons/{id}
     * Détail d'une leçon (accès réservé aux inscrits)
     */
    public function show($id): JsonResponse
    {
        $userId = request()->user()->id;

        try {
            $lecon = $this->leconService->getLeconForUser((int) $id, $userId);

            if (!$lecon) {
                return $this->notFoundResponse('Leçon non trouvée');
            }

            return $this->successResponse(
                new LeconResource($lecon),
                'Leçon récupérée'
            );

        } catch (\RuntimeException $e) {
            return $this->forbiddenResponse($e->getMessage());
        }
    }

    /**
     * GET /api/lecons/{id}/next
     * Leçon suivante
     */
    public function next($id): JsonResponse
    {
        $next = $this->leconService->getNextLecon((int) $id);

        if (!$next) {
            return $this->successResponse(null, 'Dernière leçon atteinte');
        }

        return $this->successResponse(
            new LeconResource($next),
            'Leçon suivante'
        );
    }

    /**
     * GET /api/lecons/{id}/previous
     * Leçon précédente
     */
    public function previous($id): JsonResponse
    {
        $prev = $this->leconService->getPreviousLecon((int) $id);

        if (!$prev) {
            return $this->successResponse(null, 'Première leçon');
        }

        return $this->successResponse(
            new LeconResource($prev),
            'Leçon précédente'
        );
    }

    /**
     * POST /api/lecons/{id}/complete
     * Marquer comme complétée
     */
    public function complete($id): JsonResponse
    {
        $userId = request()->user()->id;

        try {
            $this->leconService->completeLecon((int) $id, $userId);

            return $this->successResponse(message: 'Leçon marquée comme complétée');

        } catch (\RuntimeException $e) {
            return $this->errorResponse($e->getMessage());
        }
    }
}
