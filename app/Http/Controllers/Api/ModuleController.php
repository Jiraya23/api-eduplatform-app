<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Module\StoreModuleRequest;
use App\Http\Requests\Module\UpdateModuleRequest;
use App\Http\Resources\ModuleResource;
use App\Services\ModuleService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Module Controller (Admin)
 *
 * SOLID - SRP: Reçoit requête + retourne réponse uniquement.
 * Logique métier déléguée à ModuleService.
 * Réponses standardisées via ApiResponse trait.
 */
final class ModuleController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly ModuleService $moduleService
    ) {}

    /**
     * GET /api/admin/formations/{formationId}/modules
     * Liste des modules d'une formation avec leurs leçons
     */
    public function index(int $formationId): JsonResponse
    {
        $modules = $this->moduleService->getByFormation($formationId);

        return $this->successResponse(
            ModuleResource::collection($modules),
            'Modules récupérés'
        );
    }

    /**
     * POST /api/admin/formations/{formationId}/modules
     * Créer un module pour une formation
     */
    public function store(StoreModuleRequest $request, int $formationId): JsonResponse
    {
        try {
            $module = $this->moduleService->createModule(
                $formationId,
                $request->getModuleData()
            );

            return $this->createdResponse(
                new ModuleResource($module->load('lecons')),
                'Module créé avec succès'
            );

        } catch (\RuntimeException $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }

    /**
     * PUT /api/admin/modules/{id}
     * Mettre à jour un module
     */
    public function update(UpdateModuleRequest $request, int $id): JsonResponse
    {
        try {
            $module = $this->moduleService->updateModule($id, $request->getModuleData());

            return $this->successResponse(
                new ModuleResource($module->load('lecons')),
                'Module mis à jour'
            );

        } catch (\RuntimeException $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }

    /**
     * DELETE /api/admin/modules/{id}
     * Supprimer un module et ses leçons
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->moduleService->deleteModule($id);

            return $this->successResponse(message: 'Module supprimé');

        } catch (\RuntimeException $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }

    /**
     * PATCH /api/admin/formations/{formationId}/modules/reorder
     * Réordonner les modules d'une formation
     *
     * Body: { "order": [{"id": 1, "ordre": 0}, {"id": 2, "ordre": 1}] }
     */
    public function reorder(Request $request, int $formationId): JsonResponse
    {
        $request->validate([
            'order'         => ['required', 'array'],
            'order.*.id'    => ['required', 'integer', 'exists:modules,id'],
            'order.*.ordre' => ['required', 'integer', 'min:0'],
        ]);

        $this->moduleService->reorderModules($request->input('order'));

        return $this->successResponse(message: 'Modules réordonnés');
    }
}
