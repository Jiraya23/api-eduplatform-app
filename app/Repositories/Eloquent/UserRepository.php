<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Contracts\Repositories\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Hash;

final class UserRepository implements UserRepositoryInterface
{
    public function __construct(
        private readonly User $model
    ) {}

    public function getAllPaginated(int $perPage = 15, ?string $search = null, ?string $role = null): LengthAwarePaginator
    {
        $query = $this->model->with('roles');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($role) {
            $query->whereHas('roles', fn ($q) => $q->where('name', $role));
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function findById(int $id): ?User
    {
        return $this->model->with('roles')->find($id);
    }

    public function findByEmail(string $email): ?User
    {
        return $this->model
            ->where('email', $email)
            ->first();
    }

    public function create(array $data): User
    {
        // Hasher le mot de passe si présent
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }
        
        return $this->model->create($data);
    }

    public function update(int $id, array $data): User
    {
        $user = $this->model->find($id);
        
        if (!$user) {
            throw new ModelNotFoundException("Utilisateur #{$id} non trouvé");
        }
        
        // Hasher le mot de passe si présent
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }
        
        $user->update($data);
        
        return $user->fresh();
    }

    public function delete(int $id): bool
    {
        $user = $this->model->find($id);
        
        if (!$user) {
            return false;
        }
        
        return $user->delete();
    }

    public function assignRole(int $userId, int $roleId): void
    {
        $user = $this->findById($userId);
        
        if (!$user) {
            throw new ModelNotFoundException("Utilisateur #{$userId} non trouvé");
        }
        
        $user->roles()->syncWithoutDetaching($roleId);
    }

    public function revokeRole(int $userId, int $roleId): void
    {
        $user = $this->findById($userId);
        
        if (!$user) {
            throw new ModelNotFoundException("Utilisateur #{$userId} non trouvé");
        }
        
        $user->roles()->detach($roleId);
    }

    public function hasRole(int $userId, string $role): bool
    {
        $user = $this->findById($userId);
        
        if (!$user) {
            return false;
        }
        
        return $user->hasRole($role);
    }

    public function updateLastLogin(int $userId): void
    {
        $user = $this->findById($userId);
        
        if ($user) {
            $user->update(['last_login' => now()]);
        }
    }
}
