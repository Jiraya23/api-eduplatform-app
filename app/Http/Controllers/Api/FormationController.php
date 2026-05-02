<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FormationResource;
use App\Services\FormationService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Formation API Controller
 * 
 * SOLID:
 * - SRP: Gère uniquement les requêtes/réponses HTTP formation
 * - DIP: Dépend du Service (abstraction), pas directement du Repository
 * Réponses standardisées via ApiResponse trait
 */
final class FormationController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly FormationService $formationService
    ) {}

    /**
     * GET /api/formations
     * Liste paginée des formations publiées
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->input('per_page', 9);

        $filters = array_filter([
            'search' => $request->input('search'),
            'niveau' => $request->input('niveau'),
        ]);

        $formations = $this->formationService->getCatalogue($perPage, $filters);
        
        return $this->paginatedResponse(
            FormationResource::collection($formations),
            'Formations récupérées'
        );
    }

    /**
     * GET /api/formations/featured
     * Formations en vedette (page d'accueil)
     */
    public function featured(): JsonResponse
    {
        $formations = $this->formationService->getFeaturedFormations(6);
        
        return $this->successResponse(
            FormationResource::collection($formations),
            'Formations en vedette récupérées'
        );
    }

    /**
     * GET /api/formations/{id}
     * Détail complet d'une formation
     */
    public function show(int $id): JsonResponse
    {
        $formation = $this->formationService->getFormationDetail($id);
        
        if (!$formation) {
            return $this->notFoundResponse('Formation non trouvée');
        }
        
        return $this->successResponse(
            new FormationResource($formation),
            'Formation récupérée'
        );
    }

    /**
     * GET /api/formations/search
     * Recherche de formations
     */
    public function search(Request $request): JsonResponse
    {
        $request->validate([
            'q' => 'required|string|min:2',
            'categorie' => 'nullable|integer',
        ]);
        
        $results = $this->formationService->searchFormations(
            $request->input('q'),
            $request->input('categorie')
        );
        
        return $this->successResponse(
            FormationResource::collection($results),
            'Résultats de recherche'
        );
    }

    /**
     * POST /api/formations/{id}/enroll
     * Inscription à une formation (authentifié)
     * 
     * NOTE: DÉPLACER vers InscriptionController
     * Gardé ici pour compatibilité temporaire
     */
    public function enroll(Request $request, int $id): JsonResponse
    {
        $userId = $request->user()->id;
        
        try {
            $this->formationService->enrollUser($userId, $id);
        } catch (\RuntimeException $e) {
            // Déjà inscrit — pas une erreur, on continue
            if (!str_contains($e->getMessage(), 'inscrit')) {
                return $this->errorResponse($e->getMessage());
            }
        }

        $formation = $this->formationService->getFormationDetail($id);

        return $this->successResponse(
            new FormationResource($formation),
            'Accès à la formation accordé'
        );
    }

    // ============================================================
    // ROUTES ADMIN
    // ============================================================

    /**
     * GET /api/admin/formations
     * Liste paginée de toutes les formations (admin)
     */
    public function adminIndex(Request $request): JsonResponse
    {
        $perPage = (int) $request->input('per_page', 15);
        $page = (int) $request->input('page', 1);

        $formations = $this->formationService->getAllPaginated($perPage);
        
        return $this->paginatedResponse(
            FormationResource::collection($formations),
            'Formations récupérées'
        );
    }

    /**
     * POST /api/admin/formations
     * Créer une formation (admin/formateur)
     * 
     * TODO: Utiliser StoreFormationRequest
     */
    public function store(Request $request): JsonResponse
    {
        // Validation temporaire
        $data = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'categorie_id' => 'required|integer|exists:categories,id',
            'niveau' => 'required|in:DEBUTANT,INTERMEDIAIRE,AVANCE',
        ]);

        try {
            $formation = $this->formationService->createFormation($data);

            return $this->createdResponse(
                new FormationResource($formation),
                'Formation créée'
            );

        } catch (\RuntimeException $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    /**
     * PUT /api/admin/formations/{id}
     * Mettre à jour (admin/formateur)
     */
    public function update(int $id, Request $request): JsonResponse
    {
        $data = $request->validate([
            'titre' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'est_publiee' => 'boolean',
        ]);

        try {
            $formation = $this->formationService->updateFormation($id, $data);

            return $this->successResponse(
            new FormationResource($formation),
            'Formation mise à jour'
        );

        } catch (\RuntimeException $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }

    /**
     * DELETE /api/admin/formations/{id}
     * Supprimer (admin/formateur)
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->formationService->deleteFormation($id);

            return $this->successResponse(message: 'Formation supprimée');

        } catch (\RuntimeException $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    /**
     * PATCH /api/admin/formations/{id}/publish
     * Publier (admin/formateur)
     */
    public function publish(int $id): JsonResponse
    {
        try {
            $this->formationService->publishFormation($id);

            return $this->successResponse(message: 'Formation publiée');

        } catch (\RuntimeException $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }

    /**
     * PATCH /api/admin/formations/{id}/unpublish
     * Dépublier (admin/formateur)
     */
    public function unpublish(int $id): JsonResponse
    {
        try {
            $this->formationService->unpublishFormation($id);

            return $this->successResponse(message: 'Formation dépubliée');

        } catch (\RuntimeException $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }
}
