<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Contracts\Repositories\QuizRepositoryInterface;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\Reponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;

final class QuizRepository implements QuizRepositoryInterface
{
    public function __construct(
        private readonly Quiz $model,
        private readonly Question $questionModel,
        private readonly Reponse $reponseModel
    ) {}

    public function findById(int $id, array $relations = []): ?Quiz
    {
        $query = $this->model->withTimestamps();
        
        if (!empty($relations)) {
            $query->with($relations);
        }
        
        return $query->find($id);
    }

    public function findByLeconId(int $leconId): ?Quiz
    {
        return $this->model
            ->where('lecon_id', $leconId)
            ->with(['questions.reponses'])
            ->withTimestamps()
            ->first();
    }

    public function create(array $data): Quiz
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Quiz
    {
        $quiz = $this->model->find($id);
        
        if (!$quiz) {
            throw new ModelNotFoundException("Quiz #{$id} non trouvé");
        }
        
        $quiz->update($data);
        
        return $quiz->fresh();
    }

    public function delete(int $id): bool
    {
        $quiz = $this->model->find($id);
        
        if (!$quiz) {
            return false;
        }
        
        return $quiz->delete();
    }

    public function addQuestion(int $quizId, array $data): Question
    {
        $quiz = $this->model->find($quizId);
        
        if (!$quiz) {
            throw new ModelNotFoundException("Quiz #{$quizId} non trouvé");
        }
        
        $data['base_entity_id'] = null; // Sera créé par le trait
        
        return $quiz->questions()->create($data);
    }

    public function addReponse(int $questionId, array $data): Reponse
    {
        $question = $this->questionModel->find($questionId);
        
        if (!$question) {
            throw new ModelNotFoundException("Question #{$questionId} non trouvée");
        }
        
        $data['base_entity_id'] = null; // Sera créé par le trait
        
        return $question->reponses()->create($data);
    }

    public function deleteQuestion(int $questionId): bool
    {
        $question = $this->questionModel->find($questionId);
        
        if (!$question) {
            return false;
        }
        
        return $question->delete();
    }

    public function deleteReponse(int $reponseId): bool
    {
        $reponse = $this->reponseModel->find($reponseId);
        
        if (!$reponse) {
            return false;
        }
        
        return $reponse->delete();
    }
}
