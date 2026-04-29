<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Contracts\Repositories\FormationRepositoryInterface;
use App\Models\Formation;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

final class FormationRepository implements FormationRepositoryInterface
{
    public function __construct(
        private readonly Formation $model
    ) {}

    public function getAllPaginated(int $perPage = 10): LengthAwarePaginator
    {
        return $this->model
            ->with(['categorie', 'modules'])
            ->withTimestamps()
            ->paginate($perPage);
    }

    public function getPublished(int $perPage = 10, array $filters = []): LengthAwarePaginator
    {
        $query = $this->model
            ->with(['categorie'])
            ->publiee()
            ->withTimestamps();

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('titre', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['niveau'])) {
            $query->where('niveau', $filters['niveau']);
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function getFeatured(int $limit = 6): Collection
    {
        return $this->model
            ->with(['categorie'])
            ->featured()
            ->withTimestamps()
            ->limit($limit)
            ->get();
    }

    public function findById(int $id, array $relations = []): ?Formation
    {
        $query = $this->model->withTimestamps();
        
        if (!empty($relations)) {
            $query->with($relations);
        }
        
        return $query->find($id);
    }

    public function findBySlug(string $slug): ?Formation
    {
        // Note: ajoute un champ slug à la migration si besoin
        return $this->model
            ->where('slug', $slug)
            ->with(['categorie', 'modules.lecons'])
            ->first();
    }

    public function create(array $data): Formation
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Formation
    {
        $formation = $this->model->find($id);
        
        if (!$formation) {
            throw new ModelNotFoundException("Formation #{$id} non trouvée");
        }
        
        $formation->update($data);
        
        return $formation->fresh();
    }

    public function delete(int $id): bool
    {
        $formation = $this->model->find($id);
        
        if (!$formation) {
            return false;
        }
        
        return $formation->delete();
    }

    public function search(string $query, ?int $categorieId = null): Collection
    {
        $qb = $this->model
            ->where(function ($q) use ($query) {
                $q->where('titre', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })
            ->publiee();
        
        if ($categorieId !== null) {
            $qb->where('categorie_id', $categorieId);
        }
        
        return $qb->with(['categorie'])->get();
    }

    public function getByCategorie(int $categorieId, int $perPage = 10): LengthAwarePaginator
    {
        return $this->model
            ->where('categorie_id', $categorieId)
            ->publiee()
            ->with(['categorie'])
            ->paginate($perPage);
    }
}
