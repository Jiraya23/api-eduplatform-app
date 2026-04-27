<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Repositories\UserRepositoryInterface;
use App\Models\BaseEntity;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * Auth Service
 * 
 * Gère l'authentification et les opérations liées aux utilisateurs.
 * Utilise le repository via interface (DIP).
 * 
 * SOLID:
 * - SRP: Authentification uniquement
 * - OCP: Facilement extensible (2FA, OAuth, etc.)
 */
final readonly class AuthService
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) {}

    /**
     * Authentifier un utilisateur
     * 
     * @return string|null Token si succès, null si échec
     */
    public function login(string $email, string $password): ?string
    {
        $user = $this->userRepository->findByEmail($email);
        
        if (!$user) {
            return null;
        }
        
        if (!Hash::check($password, $user->password)) {
            return null;
        }
        
        // Mettre à jour last_login
        $this->userRepository->updateLastLogin($user->id);
        
        // Créer token Sanctum
        return $user->createToken('api-token')->plainTextToken;
    }

    /**
     * Inscrire un nouvel utilisateur
     * 
     * @throws \RuntimeException Si l'email existe déjà
     */
    public function register(array $data): User
    {
        // Vérifier si l'email existe
        if ($this->userRepository->findByEmail($data['email'])) {
            throw new \RuntimeException('Cet email est déjà utilisé');
        }
        
        // Créer le base_entity pour JTI
        $baseEntity = BaseEntity::create([
            'entity_type' => 'user',
            'is_active' => true,
        ]);
        
        // Ajouter base_entity_id aux données
        $data['base_entity_id'] = $baseEntity->id;
        
        return $this->userRepository->create($data);
    }

    /**
     * Récupérer l'utilisateur courant
     */
    public function getCurrentUser(int $userId): ?User
    {
        return $this->userRepository->findById($userId);
    }

    /**
     * Vérifier si l'utilisateur a une permission
     */
    public function hasPermission(int $userId, string $permission): bool
    {
        return $this->userRepository->hasRole($userId, $permission); // Simplifié
    }

    /**
     * Révoquer tous les tokens (logout)
     */
    public function logout(User $user): void
    {
        $user->tokens()->delete();
    }
}
