<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

/**
 * Auth Controller
 * 
 * SOLID - SRP: Gère uniquement les endpoints auth
 * Validation déléguée aux FormRequests
 * Réponses standardisées via ApiResponse trait
 */
final class AuthController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly AuthService $authService
    ) {}

    /**
     * POST /api/login
     * 
     * Validation: LoginRequest (séparée)
     * Rate Limit: 5 tentatives / minute
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $token = $this->authService->login(
            $request->input('email'),
            $request->input('password')
        );

        if (!$token) {
            return $this->unauthorizedResponse('Email ou mot de passe incorrect');
        }

        return $this->successResponse([
            'token' => $token,
            'token_type' => 'Bearer',
        ], 'Connexion réussie');
    }

    /**
     * POST /api/register
     * 
     * Validation: RegisterRequest (séparée)
     * Rate Limit: 3 tentatives / minute
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        try {
            $user = $this->authService->register($request->getUserData());

            return $this->createdResponse(
                new UserResource($user),
                'Inscription réussie'
            );

        } catch (\RuntimeException $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    /**
     * POST /api/logout
     */
    public function logout(): JsonResponse
    {
        $this->authService->logout(request()->user());

        return $this->successResponse(message: 'Déconnexion réussie');
    }

    /**
     * GET /api/me
     */
    public function me(): JsonResponse
    {
        $user = request()->user();

        return $this->successResponse(
            new UserResource($user),
            'Profil récupéré'
        );
    }
}
