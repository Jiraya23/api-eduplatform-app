<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Contracts\Repositories\LeconRepositoryInterface;
use App\Models\Lecon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

final class LeconRepository implements LeconRepositoryInterface
{
    public function __construct(
        private readonly Lecon $model
    ) {}

    public function getByModule(int $moduleId): Collection
    {
        return $this->model
            ->where('module_id', $moduleId)
            ->published()
            ->orderBy('ordre')
            ->with(['ressources', 'quiz.questions.reponses'])
            ->get();
    }

    public function findById(int $id, array $relations = []): ?Lecon
    {
        $query = $this->model->withTimestamps();
        
        if (!empty($relations)) {
            $query->with($relations);
        }
        
        return $query->find($id);
    }

    public function create(array $data): Lecon
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Lecon
    {
        $lecon = $this->model->find($id);
        
        if (!$lecon) {
            throw new ModelNotFoundException("Leçon #{$id} non trouvée");
        }
        
        $lecon->update($data);
        
        return $lecon->fresh();
    }

    public function delete(int $id): bool
    {
        $lecon = $this->model->find($id);
        
        if (!$lecon) {
            return false;
        }
        
        return $lecon->delete();
    }

    public function getNextLesson(int $currentLessonId): ?Lecon
    {
        $current = $this->model->find($currentLessonId);
        
        if (!$current) {
            return null;
        }
        
        return $current->nextLesson();
    }

    public function getPreviousLesson(int $currentLessonId): ?Lecon
    {
        $current = $this->model->find($currentLessonId);
        
        if (!$current) {
            return null;
        }
        
        return $current->prevLesson();
    }

    public function publish(int $id): Lecon
    {
        return $this->update($id, ['status' => 'published']);
    }

    public function unpublish(int $id): Lecon
    {
        return $this->update($id, ['status' => 'draft']);
    }
}
