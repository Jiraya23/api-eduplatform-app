<?php

declare(strict_types=1);

namespace App\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * ApiResponse Trait
 * 
 * Standardise TOUTES les réponses API.
 * Format cohérent pour succès et erreurs.
 * 
 * Usage: use ApiResponse; dans les Controllers
 */
trait ApiResponse
{
    /**
     * Réponse succès standard
     * 
     * @param mixed $data Données à retourner
     * @param string $message Message de succès
     * @param int $code HTTP code (200 par défaut)
     */
    protected function successResponse(
        mixed $data = null,
        string $message = 'Succès',
        int $code = 200
    ): JsonResponse {
        $response = [
            'success' => true,
            'message' => $message,
        ];

        if ($data !== null) {
            $response['data'] = $data;
        }

        return response()->json($response, $code);
    }

    /**
     * Réponse succès avec pagination
     * 
     * @param mixed $paginator Paginator ou ResourceCollection
     * @param string $message
     */
    protected function paginatedResponse(
        mixed $paginator,
        string $message = 'Données récupérées'
    ): JsonResponse {
        // Si c'est une collection de ressources paginée
        if ($paginator instanceof \Illuminate\Http\Resources\Json\AnonymousResourceCollection) {
            $resource = $paginator->resource;
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => $paginator,
                'meta' => [
                    'current_page' => $resource->currentPage(),
                    'last_page' => $resource->lastPage(),
                    'per_page' => $resource->perPage(),
                    'total' => $resource->total(),
                    'from' => $resource->firstItem(),
                    'to' => $resource->lastItem(),
                ],
            ]);
        }

        // Si c'est un paginator standard
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $paginator->items(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'from' => $paginator->firstItem(),
                'to' => $paginator->lastItem(),
            ],
        ]);
    }

    /**
     * Réponse créée (201)
     */
    protected function createdResponse(
        mixed $data = null,
        string $message = 'Créé avec succès'
    ): JsonResponse {
        return $this->successResponse($data, $message, 201);
    }

    /**
     * Réponse sans contenu (204)
     */
    protected function noContentResponse(string $message = 'Supprimé avec succès'): JsonResponse
    {
        return $this->successResponse(null, $message, 200);
    }

    /**
     * Réponse erreur standard
     * 
     * @param string $message Message d'erreur
     * @param int $code HTTP code (400 par défaut)
     * @param array|null $errors Erreurs détaillées (validation)
     */
    protected function errorResponse(
        string $message = 'Erreur',
        int $code = 400,
        ?array $errors = null
    ): JsonResponse {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $code);
    }

    /**
     * Erreur 401 - Non authentifié
     */
    protected function unauthorizedResponse(string $message = 'Non authentifié'): JsonResponse
    {
        return $this->errorResponse($message, 401);
    }

    /**
     * Erreur 403 - Accès interdit
     */
    protected function forbiddenResponse(string $message = 'Accès interdit'): JsonResponse
    {
        return $this->errorResponse($message, 403);
    }

    /**
     * Erreur 404 - Non trouvé
     */
    protected function notFoundResponse(string $message = 'Ressource non trouvée'): JsonResponse
    {
        return $this->errorResponse($message, 404);
    }

    /**
     * Erreur 422 - Validation
     */
    protected function validationErrorResponse(
        array $errors,
        string $message = 'Données invalides'
    ): JsonResponse {
        return $this->errorResponse($message, 422, $errors);
    }

    /**
     * Erreur 429 - Rate Limit
     */
    protected function tooManyRequestsResponse(string $message = 'Trop de requêtes'): JsonResponse
    {
        return $this->errorResponse($message, 429);
    }

    /**
     * Erreur 500 - Serveur
     */
    protected function serverErrorResponse(string $message = 'Erreur serveur'): JsonResponse
    {
        return $this->errorResponse($message, 500);
    }
}
