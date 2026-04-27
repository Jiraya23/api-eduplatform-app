<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * AuthController Feature Test
 * 
 * Tests d'intégration de l'authentification API.
 */
final class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_registers_new_user(): void
    {
        // Act
        $response = $this->postJson('/api/register', [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        // Assert
        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'message' => 'Inscription réussie',
            ])
            ->assertJsonStructure([
                'data' => ['id', 'email', 'first_name', 'last_name'],
            ]);

        $this->assertDatabaseHas('users', [
            'email' => 'john@example.com',
            'first_name' => 'John',
        ]);
    }

    #[Test]
    public function it_requires_password_confirmation(): void
    {
        // Act
        $response = $this->postJson('/api/register', [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'password' => 'Password123!',
            // password_confirmation manquant
        ]);

        // Assert
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['password']);
    }

    #[Test]
    public function it_requires_strong_password(): void
    {
        // Act
        $response = $this->postJson('/api/register', [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'password' => '12345678', // Pas assez fort
            'password_confirmation' => '12345678',
        ]);

        // Assert
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['password']);
    }

    #[Test]
    public function it_prevents_duplicate_email_registration(): void
    {
        // Arrange
        User::factory()->create(['email' => 'exists@example.com']);

        // Act
        $response = $this->postJson('/api/register', [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'exists@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        // Assert
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    #[Test]
    public function it_logs_in_valid_user(): void
    {
        // Arrange
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
        ]);

        // Act
        $response = $this->postJson('/api/login', [
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        // Assert
        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Connexion réussie',
            ])
            ->assertJsonStructure([
                'data' => [
                    'token',
                    'token_type',
                ],
            ]);
    }

    #[Test]
    public function it_rejects_invalid_credentials(): void
    {
        // Arrange
        User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
        ]);

        // Act
        $response = $this->postJson('/api/login', [
            'email' => 'test@example.com',
            'password' => 'wrongpassword',
        ]);

        // Assert
        $response->assertStatus(401)
            ->assertJson([
                'success' => false,
                'message' => 'Email ou mot de passe incorrect',
            ]);
    }

    #[Test]
    public function it_rejects_nonexistent_user(): void
    {
        // Act
        $response = $this->postJson('/api/login', [
            'email' => 'nonexistent@example.com',
            'password' => 'password123',
        ]);

        // Assert
        $response->assertStatus(401)
            ->assertJson([
                'success' => false,
                'message' => 'Email ou mot de passe incorrect',
            ]);
    }

    #[Test]
    public function it_returns_authenticated_user_profile(): void
    {
        // Arrange
        $user = User::factory()->create();

        // Act
        $response = $this->actingAs($user)
            ->getJson('/api/me');

        // Assert
        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'id' => $user->id,
                    'email' => $user->email,
                ],
            ]);
    }

    #[Test]
    public function it_requires_authentication_for_me_endpoint(): void
    {
        // Act
        $response = $this->getJson('/api/me');

        // Assert
        $response->assertStatus(401)
            ->assertJson([
                'success' => false,
                'message' => 'Non authentifié. Veuillez vous connecter.',
            ]);
    }

    #[Test]
    public function it_logs_out_user(): void
    {
        // Arrange
        $user = User::factory()->create();

        // Act
        $response = $this->actingAs($user)
            ->postJson('/api/logout');

        // Assert
        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Déconnexion réussie',
            ]);
    }

    #[Test]
    public function it_applies_rate_limit_on_login(): void
    {
        // Arrange
        $email = 'test@example.com';

        // Act - 6 tentatives (limite à 5)
        for ($i = 0; $i < 6; $i++) {
            $response = $this->postJson('/api/login', [
                'email' => $email,
                'password' => 'wrong',
            ]);
        }

        // Assert - La 6ème doit être bloquée (429)
        $response->assertStatus(429);
        // Le message 429 est géré par Laravel (Too Many Attempts)
        // On vérifie uniquement le status code
    }

    #[Test]
    public function it_applies_rate_limit_on_register(): void
    {
        // Act - 4 tentatives (limite à 3)
        for ($i = 0; $i < 4; $i++) {
            $response = $this->postJson('/api/register', [
                'first_name' => 'Test',
                'last_name' => 'User',
                'email' => "test{$i}@example.com",
                'password' => 'Password123!',
                'password_confirmation' => 'Password123!',
            ]);
        }

        // Assert - La 4ème doit être bloquée
        $response->assertStatus(429);
    }
}
