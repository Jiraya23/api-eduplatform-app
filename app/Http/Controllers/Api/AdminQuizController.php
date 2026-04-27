<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Quiz\StoreQuestionRequest;
use App\Http\Requests\Quiz\StoreQuizRequest;
use App\Http\Requests\Quiz\UpdateQuestionRequest;
use App\Http\Requests\Quiz\UpdateQuizRequest;
use App\Http\Resources\QuestionResource;
use App\Http\Resources\QuizResource;
use App\Services\AdminQuizService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

/**
 * Admin Quiz Controller
 *
 * SOLID - SRP: Reçoit requête + retourne réponse uniquement.
 * Gère le CRUD quiz ET questions (liés — cohésion forte justifiée).
 * Réponses standardisées via ApiResponse trait.
 */
final class AdminQuizController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly AdminQuizService $adminQuizService
    ) {}

    /**
     * GET /api/admin/quizzes
     * Liste tous les quiz
     */
    public function index(): JsonResponse
    {
        $quizzes = $this->adminQuizService->getAllQuizzes();

        return $this->successResponse(
            QuizResource::collection($quizzes),
            'Quiz récupérés'
        );
    }

    /**
     * GET /api/admin/quizzes/{id}
     * Détail d'un quiz avec questions et réponses
     */
    public function show(int $id): JsonResponse
    {
        try {
            $quiz = $this->adminQuizService->getQuiz($id);

            return $this->successResponse(
                new QuizResource($quiz),
                'Quiz récupéré'
            );

        } catch (\RuntimeException $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }

    /**
     * POST /api/admin/lecons/{leconId}/quiz
     * Créer un quiz pour une leçon
     */
    public function store(StoreQuizRequest $request, int $leconId): JsonResponse
    {
        try {
            $quiz = $this->adminQuizService->createQuiz(
                $leconId,
                $request->getQuizData()
            );

            return $this->createdResponse(
                new QuizResource($quiz->load('questions.reponses')),
                'Quiz créé avec succès'
            );

        } catch (\RuntimeException $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    /**
     * PUT /api/admin/quizzes/{id}
     * Mettre à jour un quiz
     */
    public function update(UpdateQuizRequest $request, int $id): JsonResponse
    {
        try {
            $quiz = $this->adminQuizService->updateQuiz($id, $request->getQuizData());

            return $this->successResponse(
                new QuizResource($quiz->load('questions.reponses')),
                'Quiz mis à jour'
            );

        } catch (\RuntimeException $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }

    /**
     * DELETE /api/admin/quizzes/{id}
     * Supprimer un quiz et ses questions
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->adminQuizService->deleteQuiz($id);

            return $this->successResponse(message: 'Quiz supprimé');

        } catch (\RuntimeException $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }

    /**
     * POST /api/admin/quizzes/{quizId}/questions
     * Ajouter une question avec ses réponses
     */
    public function addQuestion(StoreQuestionRequest $request, int $quizId): JsonResponse
    {
        try {
            $question = $this->adminQuizService->addQuestion(
                $quizId,
                $request->getQuestionData()
            );

            return $this->createdResponse(
                new QuestionResource($question),
                'Question ajoutée'
            );

        } catch (\RuntimeException $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    /**
     * PUT /api/admin/questions/{id}
     * Mettre à jour une question
     */
    public function updateQuestion(UpdateQuestionRequest $request, int $id): JsonResponse
    {
        try {
            $question = $this->adminQuizService->updateQuestion($id, $request->getQuestionData());

            return $this->successResponse(
                new QuestionResource($question),
                'Question mise à jour'
            );

        } catch (\RuntimeException $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }

    /**
     * DELETE /api/admin/questions/{id}
     * Supprimer une question et ses réponses
     */
    public function destroyQuestion(int $id): JsonResponse
    {
        try {
            $this->adminQuizService->deleteQuestion($id);

            return $this->successResponse(message: 'Question supprimée');

        } catch (\RuntimeException $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }
}
