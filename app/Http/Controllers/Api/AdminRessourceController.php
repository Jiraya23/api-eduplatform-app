<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ressource;
use App\Models\BaseEntity;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Admin Ressource Controller
 */
final class AdminRessourceController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/admin/lecons/{leconId}/ressources
     */
    public function index(int $leconId): JsonResponse
    {
        $ressources = Ressource::where('lecon_id', $leconId)->get();
        return $this->successResponse($ressources, 'Ressources récupérées');
    }

    /**
     * POST /api/admin/lecons/{leconId}/ressources
     */
    public function store(Request $request, int $leconId): JsonResponse
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'url' => 'required|string|max:1000',
            'type' => 'required|string|in:PDF,IMAGE,DOCUMENT,VIDEO,CODE',
        ]);

        $baseEntity = BaseEntity::create([
            'entity_type' => 'ressource',
            'is_active' => true,
        ]);

        $ressource = Ressource::create([
            'base_entity_id' => $baseEntity->id,
            'lecon_id' => $leconId,
            'nom' => $validated['nom'],
            'url' => $validated['url'],
            'type' => $validated['type'],
        ]);

        return $this->createdResponse($ressource, 'Ressource créée');
    }

    /**
     * DELETE /api/admin/ressources/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        $ressource = Ressource::find($id);

        if (!$ressource) {
            return $this->notFoundResponse('Ressource non trouvée');
        }

        $ressource->delete();

        return $this->successResponse(message: 'Ressource supprimée');
    }
}
