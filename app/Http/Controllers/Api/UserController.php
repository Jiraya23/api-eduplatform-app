<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Requests\User\UpdateUserRoleRequest;
use App\Http\Resources\UserResource;
use App\Services\UserService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * User Controller (Admin)
 *
 * SOLID - SRP: Reçoit requête + retourne réponse uniquement.
 * Logique métier déléguée à UserService.
 * Réponses standardisées via ApiResponse trait.
 */
final class UserController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly UserService $userService
    ) {}

    /**
     * GET /api/admin/users
     * Liste paginée des utilisateurs avec filtres search + role
     *
     * Query params: ?search=jean&role=etudiant&per_page=15
     */
    public function index(Request $request): JsonResponse
    {
        $users = $this->userService->getAllPaginated(
            perPage: (int) $request->input('per_page', 15),
            search:  $request->input('search'),
            role:    $request->input('role'),
        );

        return $this->paginatedResponse(
            UserResource::collection($users),
            'Utilisateurs récupérés'
        );
    }

    /**
     * GET /api/admin/users/{id}
     * Détail d'un utilisateur
     */
    public function show(int $id): JsonResponse
    {
        try {
            $user = $this->userService->getUser($id);

            return $this->successResponse(
                new UserResource($user),
                'Utilisateur récupéré'
            );

        } catch (\RuntimeException $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }

    /**
     * PUT /api/admin/users/{id}
     * Mettre à jour le profil d'un utilisateur
     */
    public function update(UpdateUserRequest $request, int $id): JsonResponse
    {
        try {
            $user = $this->userService->updateUser($id, $request->getUserData());

            return $this->successResponse(
                new UserResource($user),
                'Utilisateur mis à jour'
            );

        } catch (\RuntimeException $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }

    /**
     * DELETE /api/admin/users/{id}
     * Supprimer un utilisateur
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        try {
            $this->userService->deleteUser($id, $request->user()->id);

            return $this->successResponse(message: 'Utilisateur supprimé');

        } catch (\RuntimeException $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    /**
     * PATCH /api/admin/users/{id}/role
     * Changer le rôle d'un utilisateur
     */
    public function updateRole(UpdateUserRoleRequest $request, int $id): JsonResponse
    {
        try {
            $user = $this->userService->updateRole($id, $request->input('role'));

            return $this->successResponse(
                new UserResource($user),
                'Rôle mis à jour'
            );

        } catch (\RuntimeException $e) {
            return $this->errorResponse($e->getMessage());
        }
    }
}
