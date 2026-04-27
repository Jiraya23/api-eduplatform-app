<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Repositories\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * User Service (Admin)
 *
 * Logique métier d'administration des utilisateurs.
 *
 * SOLID:
 * - SRP: Gestion admin utilisateurs uniquement
 * - DIP: Dépend de UserRepositoryInterface, pas de l'implémentation
 */
final readonly class UserService
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) {}

    /**
     * Récupérer tous les utilisateurs paginés avec filtres
     */
    public function getAllPaginated(int $perPage = 15, ?string $search = null, ?string $role = null): LengthAwarePaginator
    {
        return $this->userRepository->getAllPaginated($perPage, $search, $role);
    }

    /**
     * Récupérer un utilisateur par ID
     *
     * @throws \RuntimeException Si non trouvé
     */
    public function getUser(int $id): User
    {
        $user = $this->userRepository->findById($id);

        if (!$user) {
            throw new \RuntimeException('Utilisateur non trouvé');
        }

        return $user;
    }

    /**
     * Mettre à jour un utilisateur (admin)
     *
     * @throws \RuntimeException Si non trouvé
     */
    public function updateUser(int $id, array $data): User
    {
        $user = $this->userRepository->findById($id);

        if (!$user) {
            throw new \RuntimeException('Utilisateur non trouvé');
        }

        return $this->userRepository->update($id, $data);
    }

    /**
     * Supprimer un utilisateur (admin)
     * Empêche l'auto-suppression
     *
     * @throws \RuntimeException Si non trouvé ou auto-suppression
     */
    public function deleteUser(int $id, int $currentUserId): bool
    {
        if ($id === $currentUserId) {
            throw new \RuntimeException('Vous ne pouvez pas supprimer votre propre compte');
        }

        $user = $this->userRepository->findById($id);

        if (!$user) {
            throw new \RuntimeException('Utilisateur non trouvé');
        }

        return $this->userRepository->delete($id);
    }

    /**
     * Mettre à jour le rôle d'un utilisateur (admin)
     * Remplace le rôle actuel par le nouveau (syncRoles)
     *
     * @throws \RuntimeException Si non trouvé ou rôle invalide
     */
    public function updateRole(int $id, string $role): User
    {
        $allowedRoles = ['admin', 'formateur', 'etudiant'];

        if (!in_array($role, $allowedRoles, true)) {
            throw new \RuntimeException('Rôle invalide. Valeurs acceptées : ' . implode(', ', $allowedRoles));
        }

        $user = $this->userRepository->findById($id);

        if (!$user) {
            throw new \RuntimeException('Utilisateur non trouvé');
        }

        $user->syncRoles([$role]);

        return $user->fresh()->load('roles');
    }
}
