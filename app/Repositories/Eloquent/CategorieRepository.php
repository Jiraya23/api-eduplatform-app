<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Contracts\Repositories\CategorieRepositoryInterface;
use App\Models\Categorie;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

final class CategorieRepository implements CategorieRepositoryInterface
{
    public function __construct(
        private readonly Categorie $model
    ) {}

    public function getAllActive(): Collection
    {
        return $this->model
            ->active()
            ->orderBy('ordre_affichage')
            ->withTimestamps()
            ->get();
    }

    public function findById(int $id): ?Categorie
    {
        return $this->model
            ->withTimestamps()
            ->find($id);
    }

    public function findBySlug(string $slug): ?Categorie
    {
        return $this->model
            ->where('slug', $slug)
            ->first();
    }

    public function create(array $data): Categorie
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Categorie
    {
        $categorie = $this->model->find($id);
        
        if (!$categorie) {
            throw new ModelNotFoundException("Catégorie #{$id} non trouvée");
        }
        
        $categorie->update($data);
        
        return $categorie->fresh();
    }

    public function delete(int $id): bool
    {
        $categorie = $this->model->find($id);
        
        if (!$categorie) {
            return false;
        }
        
        // Vérifier s'il y a des formations liées
        if ($categorie->formations()->count() > 0) {
            throw new \RuntimeException("Impossible de supprimer : des formations sont liées");
        }
        
        return $categorie->delete();
    }

    public function getWithFormationsCount(): Collection
    {
        return $this->model
            ->active()
            ->withCount('formations')
            ->orderBy('ordre_affichage')
            ->get();
    }
}
