<?php

declare(strict_types=1);

namespace App\Contracts\Repositories;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface UserRepositoryInterface
{
    /**
     * Récupérer tous les utilisateurs paginés avec filtres optionnels
     */
    public function getAllPaginated(int $perPage = 15, ?string $search = null, ?string $role = null): LengthAwarePaginator;

    /**
     * Trouver un utilisateur par ID
     */
    public function findById(int $id): ?User;

    /**
     * Trouver un utilisateur par email
     */
    public function findByEmail(string $email): ?User;

    /**
     * Créer un utilisateur
     */
    public function create(array $data): User;

    /**
     * Mettre à jour un utilisateur
     */
    public function update(int $id, array $data): User;

    /**
     * Supprimer un utilisateur
     */
    public function delete(int $id): bool;

    /**
     * Attribuer un rôle à un utilisateur
     */
    public function assignRole(int $userId, int $roleId): void;

    /**
     * Révoquer un rôle d'un utilisateur
     */
    public function revokeRole(int $userId, int $roleId): void;

    /**
     * Vérifier si l'utilisateur a un rôle
     */
    public function hasRole(int $userId, string $role): bool;

    /**
     * Mettre à jour la date de dernière connexion
     */
    public function updateLastLogin(int $userId): void;
}
