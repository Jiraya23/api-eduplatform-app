<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Repositories\LeconRepositoryInterface;
use App\Contracts\Repositories\QuizRepositoryInterface;
use App\Models\BaseEntity;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Database\Eloquent\Collection;

/**
 * Admin Quiz Service
 *
 * Logique métier d'administration des quiz et questions.
 * Séparé de QuizService (apprenant) — SRP strict.
 *
 * SOLID:
 * - SRP: Opérations admin quiz/questions uniquement
 * - DIP: Dépend des interfaces, pas des implémentations
 */
final readonly class AdminQuizService
{
    public function __construct(
        private QuizRepositoryInterface $quizRepository,
        private LeconRepositoryInterface $leconRepository,
    ) {}

    /**
     * Récupérer tous les quiz (admin)
     */
    public function getAllQuizzes(): Collection
    {
        return Quiz::with(['lecon', 'questions.reponses'])->get();
    }

    /**
     * Récupérer un quiz par ID avec questions et réponses
     *
     * @throws \RuntimeException Si quiz non trouvé
     */
    public function getQuiz(int $id): Quiz
    {
        $quiz = $this->quizRepository->findById($id, ['questions.reponses', 'lecon']);

        if (!$quiz) {
            throw new \RuntimeException('Quiz non trouvé');
        }

        return $quiz;
    }

    /**
     * Créer un quiz pour une leçon (admin)
     *
     * @throws \RuntimeException Si leçon non trouvée ou quiz déjà existant
     */
    public function createQuiz(int $leconId, array $data): Quiz
    {
        $lecon = $this->leconRepository->findById($leconId);

        if (!$lecon) {
            throw new \RuntimeException('Leçon non trouvée');
        }

        $existing = $this->quizRepository->findByLeconId($leconId);

        if ($existing) {
            throw new \RuntimeException('Cette leçon possède déjà un quiz');
        }

        $baseEntity = BaseEntity::create([
            'entity_type' => 'quiz',
            'is_active'   => true,
        ]);

        $data['lecon_id']       = $leconId;
        $data['base_entity_id'] = $baseEntity->id;

        return $this->quizRepository->create($data);
    }

    /**
     * Mettre à jour un quiz (admin)
     *
     * @throws \RuntimeException Si quiz non trouvé
     */
    public function updateQuiz(int $id, array $data): Quiz
    {
        $quiz = $this->quizRepository->findById($id);

        if (!$quiz) {
            throw new \RuntimeException('Quiz non trouvé');
        }

        return $this->quizRepository->update($id, $data);
    }

    /**
     * Supprimer un quiz et ses questions/réponses (admin)
     *
     * @throws \RuntimeException Si quiz non trouvé
     */
    public function deleteQuiz(int $id): bool
    {
        $quiz = $this->quizRepository->findById($id);

        if (!$quiz) {
            throw new \RuntimeException('Quiz non trouvé');
        }

        return $this->quizRepository->delete($id);
    }

    /**
     * Ajouter une question à un quiz avec ses réponses (admin)
     * 
     * $data = [
     *   'texte'   => 'Texte de la question',
     *   'type'    => 'QCM|VRAI_FAUX',
     *   'reponses' => [
     *     ['texte' => '...', 'est_correcte' => true],
     *     ...
     *   ]
     * ]
     *
     * @throws \RuntimeException Si quiz non trouvé
     */
    public function addQuestion(int $quizId, array $data): Question
    {
        $quiz = $this->quizRepository->findById($quizId);

        if (!$quiz) {
            throw new \RuntimeException('Quiz non trouvé');
        }

        $baseEntity = BaseEntity::create([
            'entity_type' => 'question',
            'is_active'   => true,
        ]);

        $question = $this->quizRepository->addQuestion($quizId, [
            'texte'          => $data['texte'],
            'type'           => $data['type'],
            'base_entity_id' => $baseEntity->id,
        ]);

        // Créer les réponses associées
        if (!empty($data['reponses'])) {
            foreach ($data['reponses'] as $reponse) {
                $reponseEntity = BaseEntity::create([
                    'entity_type' => 'reponse',
                    'is_active'   => true,
                ]);

                $this->quizRepository->addReponse($question->id, [
                    'texte'          => $reponse['texte'],
                    'est_correcte'   => $reponse['est_correcte'] ?? false,
                    'base_entity_id' => $reponseEntity->id,
                ]);
            }
        }

        return $question->load('reponses');
    }

    /**
     * Mettre à jour une question (admin)
     *
     * @throws \RuntimeException Si question non trouvée
     */
    public function updateQuestion(int $questionId, array $data): Question
    {
        $question = Question::find($questionId);

        if (!$question) {
            throw new \RuntimeException('Question non trouvée');
        }

        $question->update(array_filter([
            'texte' => $data['texte'] ?? null,
            'type'  => $data['type'] ?? null,
        ], fn ($v) => $v !== null));

        return $question->fresh()->load('reponses');
    }

    /**
     * Supprimer une question et ses réponses (admin)
     *
     * @throws \RuntimeException Si question non trouvée
     */
    public function deleteQuestion(int $questionId): bool
    {
        $question = Question::find($questionId);

        if (!$question) {
            throw new \RuntimeException('Question non trouvée');
        }

        return $this->quizRepository->deleteQuestion($questionId);
    }
}
