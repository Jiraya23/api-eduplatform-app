<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\QuizResource;
use App\Services\QuizService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Quiz Controller
 * 
 * SOLID - SRP: Reçoit requête + retourne réponse uniquement
 * Réponses standardisées via ApiResponse trait
 */
final class QuizController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly QuizService $quizService
    ) {}

    /**
     * GET /api/lecons/{leconId}/quiz
     * Quiz d'une leçon
     */
    public function show(int $leconId): JsonResponse
    {
        $quiz = $this->quizService->getQuizByLecon($leconId);

        if (!$quiz) {
            return $this->notFoundResponse('Quiz non trouvé');
        }

        return $this->successResponse(
            new QuizResource($quiz->load('questions.reponses')),
            'Quiz récupéré'
        );
    }

    /**
     * POST /api/quizzes/{quizId}/submit
     * Soumettre les réponses
     * 
     * Body: { "answers": { "question_id": "reponse_id", ... } }
     */
    public function submit(int $quizId, Request $request): JsonResponse
    {
        $request->validate([
            'answers' => ['present', 'array'],
        ]);

        try {
            $result = $this->quizService->submitQuiz(
                $quizId,
                $request->input('answers')
            );

            $quiz = $this->quizService->getQuizWithQuestions($quizId);
            $quiz->resultat = $result;
            
            return $this->successResponse(
                new QuizResource($quiz),
                'Quiz soumis'
            );

        } catch (\RuntimeException $e) {
            return $this->errorResponse($e->getMessage());
        }
    }
}
