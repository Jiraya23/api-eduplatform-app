<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Lecon\StoreLeconRequest;
use App\Http\Requests\Lecon\UpdateLeconRequest;
use App\Http\Resources\LeconResource;
use App\Services\AdminLeconService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

/**
 * Admin Leçon Controller
 *
 * SOLID - SRP: Reçoit requête + retourne réponse uniquement.
 * Logique métier déléguée à AdminLeconService.
 * Séparé de LeconController (apprenant) — responsabilités distinctes.
 * Réponses standardisées via ApiResponse trait.
 */
final class AdminLeconController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly AdminLeconService $adminLeconService
    ) {}

    /**
     * GET /api/admin/lecons/{id}
     * Récupérer une leçon individuelle
     */
    public function show($id): JsonResponse
    {
        try {
            $lecon = $this->adminLeconService->getLecon((int) $id);

            return $this->successResponse(
                new LeconResource($lecon->load(['ressources', 'quiz'])),
                'Leçon récupérée'
            );

        } catch (\RuntimeException $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }

    /**
     * GET /api/admin/modules/{moduleId}/lecons
     * Liste toutes les leçons d'un module (tous statuts)
     */
    public function index($moduleId): JsonResponse
    {
        try {
            $lecons = $this->adminLeconService->getByModule((int) $moduleId);

            return $this->successResponse(
                LeconResource::collection($lecons),
                'Leçons récupérées'
            );

        } catch (\RuntimeException $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }

    /**
     * POST /api/admin/modules/{moduleId}/lecons
     * Créer une leçon dans un module
     */
    public function store(StoreLeconRequest $request, $moduleId): JsonResponse
    {
        try {
            $lecon = $this->adminLeconService->createLecon(
                (int) $moduleId,
                $request->getLeconData()
            );

            return $this->createdResponse(
                new LeconResource($lecon->load('ressources', 'quiz')),
                'Leçon créée avec succès'
            );

        } catch (\RuntimeException $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }

    /**
     * PUT /api/admin/lecons/{id}
     * Mettre à jour une leçon
     */
    public function update(UpdateLeconRequest $request, $id): JsonResponse
    {
        try {
            $lecon = $this->adminLeconService->updateLecon((int) $id, $request->getLeconData());

            return $this->successResponse(
                new LeconResource($lecon->load('ressources', 'quiz')),
                'Leçon mise à jour'
            );

        } catch (\RuntimeException $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }

    /**
     * DELETE /api/admin/lecons/{id}
     * Supprimer une leçon
     */
    public function destroy($id): JsonResponse
    {
        try {
            $this->adminLeconService->deleteLecon((int) $id);

            return $this->successResponse(message: 'Leçon supprimée');

        } catch (\RuntimeException $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }

    /**
     * PATCH /api/admin/lecons/{id}/publish
     * Publier une leçon
     */
    public function publish($id): JsonResponse
    {
        try {
            $lecon = $this->adminLeconService->publishLecon((int) $id);

            return $this->successResponse(
                new LeconResource($lecon),
                'Leçon publiée'
            );

        } catch (\RuntimeException $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }

    /**
     * PATCH /api/admin/lecons/{id}/unpublish
     * Dépublier une leçon
     */
    public function unpublish($id): JsonResponse
    {
        try {
            $lecon = $this->adminLeconService->unpublishLecon((int) $id);

            return $this->successResponse(
                new LeconResource($lecon),
                'Leçon dépubliée'
            );

        } catch (\RuntimeException $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }
}
