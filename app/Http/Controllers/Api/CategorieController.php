<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategorieResource;
use App\Http\Resources\FormationResource;
use App\Services\CategorieService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Categorie Controller
 * 
 * SOLID - SRP: Reçoit requête + retourne réponse uniquement
 * ZERO logique métier ici (déleguée à CategorieService)
 * Réponses standardisées via ApiResponse trait
 */
final class CategorieController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly CategorieService $categorieService
    ) {}

    /**
     * GET /api/categories
     * Liste des catégories actives
     */
    public function index(): JsonResponse
    {
        $categories = $this->categorieService->getAllActive();

        return $this->successResponse(
            CategorieResource::collection($categories),
            'Catégories récupérées'
        );
    }

    /**
     * GET /api/categories/{id}/formations
     * Formations d'une catégorie
     */
    public function formations(int $id, Request $request): JsonResponse
    {
        $perPage = $request->input('per_page', 9);
        
        $formations = $this->categorieService->getFormationsByCategorie($id, $perPage);

        return $this->paginatedResponse(
            FormationResource::collection($formations),
            'Formations de la catégorie récupérées'
        );
    }

    /**
     * POST /api/admin/categories
     * Créer une catégorie (admin)
     * 
     * TODO: FormRequest StoreCategorieRequest
     */
    public function store(Request $request): JsonResponse
    {
        // Validation simple temporaire
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'slug' => 'required|string|unique:categories',
            'description' => 'nullable|string',
        ]);

        try {
            $categorie = $this->categorieService->create($data);

            return $this->createdResponse(
                new CategorieResource($categorie),
                'Catégorie créée'
            );

        } catch (\RuntimeException $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    /**
     * PUT /api/admin/categories/{id}
     * Mettre à jour une catégorie (admin)
     */
    public function update(int $id, Request $request): JsonResponse
    {
        $data = $request->validate([
            'nom' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
        ]);

        try {
            $categorie = $this->categorieService->update($id, $data);

            return $this->successResponse(
                new CategorieResource($categorie),
                'Catégorie mise à jour'
            );

        } catch (\RuntimeException $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }

    /**
     * DELETE /api/admin/categories/{id}
     * Supprimer une catégorie (admin)
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->categorieService->delete($id);

            return $this->successResponse(message: 'Catégorie supprimée');

        } catch (\RuntimeException $e) {
            return $this->errorResponse($e->getMessage());
        }
    }
}
