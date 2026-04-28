<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Repositories\QuizRepositoryInterface;
use App\Models\Quiz;
use Illuminate\Database\Eloquent\Collection;

/**
 * Quiz Service
 * 
 * Gère la logique métier des quiz, questions et réponses.
 * 
 * SOLID:
 * - SRP: Logique quiz uniquement
 * - DIP: Injecte les repositories via interfaces
 */
final readonly class QuizService
{
    public function __construct(
        private QuizRepositoryInterface $quizRepository
    ) {}

    /**
     * Récupérer un quiz par ID avec questions et réponses
     */
    public function getQuizWithQuestions(int $quizId): ?Quiz
    {
        return $this->quizRepository->findById($quizId, [
            'questions.reponses',
            'lecon'
        ]);
    }

    /**
     * Récupérer le quiz d'une leçon
     */
    public function getQuizByLecon(int $leconId): ?Quiz
    {
        return $this->quizRepository->findByLeconId($leconId);
    }

    /**
     * Soumettre les réponses d'un quiz et calculer le score
     * 
     * @return array ['score' => int, 'total' => int, 'passed' => bool]
     */
    public function submitQuiz(int $quizId, array $userAnswers): array
    {
        $quiz = $this->quizRepository->findById($quizId, ['questions.reponses']);
        
        if (!$quiz) {
            throw new \RuntimeException('Quiz non trouvé');
        }
        
        $score = 0;
        $total = $quiz->questions->count();
        $results = [];
        
        foreach ($quiz->questions as $question) {
            $userAnswer = $userAnswers[(string) $question->id] ?? $userAnswers[$question->id] ?? null;
            $correct = $this->isAnswerCorrect($question, $userAnswer);
            
            if ($correct) {
                $score++;
            }
            
            $results[] = [
                'question_id' => $question->id,
                'correct' => $correct,
                'user_answer' => $userAnswer,
            ];
        }
        
        $passed = $total > 0 && ($score / $total * 100) >= $quiz->score_minimal;
        
        return [
            'score' => $score,
            'total' => $total,
            'percentage' => $total > 0 ? round(($score / $total) * 100, 2) : 0,
            'passed' => $passed,
            'results' => $results,
        ];
    }

    /**
     * Vérifier si une réponse est correcte
     */
    private function isAnswerCorrect($question, $userAnswer): bool
    {
        if ($question->type === 'QCM') {
            // Pour QCM: réponses multiples
            $correctAnswers = $question->reponses
                ->where('est_correcte', true)
                ->pluck('id')
                ->sort()
                ->values()
                ->toArray();
            
            $userAnswers = collect((array) $userAnswer)
                ->sort()
                ->values()
                ->toArray();
            
            return $correctAnswers === $userAnswers;
        }
        
        // Pour VRAI_FAUX
        $correctAnswer = $question->reponses
            ->where('est_correcte', true)
            ->first();
        
        return $correctAnswer && $correctAnswer->id == $userAnswer;
    }

    /**
     * Créer un nouveau quiz pour une leçon
     */
    public function createQuiz(int $leconId, string $titre, int $scoreMinimal = 70): Quiz
    {
        return $this->quizRepository->create([
            'lecon_id' => $leconId,
            'titre' => $titre,
            'score_minimal' => $scoreMinimal,
        ]);
    }

    /**
     * Ajouter une question à un quiz
     */
    public function addQuestion(int $quizId, string $texte, string $type): int
    {
        $question = $this->quizRepository->addQuestion($quizId, [
            'texte' => $texte,
            'type' => $type,
        ]);
        
        return $question->id;
    }

    /**
     * Ajouter une réponse à une question
     */
    public function addReponse(int $questionId, string $texte, bool $estCorrecte): void
    {
        $this->quizRepository->addReponse($questionId, [
            'texte' => $texte,
            'est_correcte' => $estCorrecte,
        ]);
    }

    /**
     * Supprimer un quiz
     */
    public function deleteQuiz(int $quizId): bool
    {
        return $this->quizRepository->delete($quizId);
    }
}
