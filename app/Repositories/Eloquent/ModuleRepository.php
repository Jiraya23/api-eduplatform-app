<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Contracts\Repositories\ModuleRepositoryInterface;
use App\Models\Module;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

final class ModuleRepository implements ModuleRepositoryInterface
{
    public function __construct(
        private readonly Module $model
    ) {}

    public function getByFormation(int $formationId): Collection
    {
        return $this->model
            ->where('formation_id', $formationId)
            ->with(['lecons' => fn ($q) => $q->orderBy('ordre')])
            ->orderBy('ordre')
            ->get();
    }

    public function findById(int $id, array $relations = []): ?Module
    {
        $query = $this->model->newQuery();

        if (!empty($relations)) {
            $query->with($relations);
        }

        return $query->find($id);
    }

    public function create(array $data): Module
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Module
    {
        $module = $this->model->find($id);

        if (!$module) {
            throw new ModelNotFoundException("Module #{$id} non trouvé");
        }

        $module->update($data);

        return $module->fresh();
    }

    public function delete(int $id): bool
    {
        $module = $this->model->find($id);

        if (!$module) {
            return false;
        }

        return $module->delete();
    }

    public function reorder(array $order): void
    {
        foreach ($order as $item) {
            $this->model
                ->where('id', $item['id'])
                ->update(['ordre' => $item['ordre']]);
        }
    }
}
