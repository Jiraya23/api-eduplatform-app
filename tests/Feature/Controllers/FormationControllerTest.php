<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers;

use App\Models\Formation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * FormationController Feature Test
 * 
 * Tests d'intégration des endpoints API formations.
 * Utilise la vraie base de données (RefreshDatabase).
 */
final class FormationControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_returns_published_formations_list(): void
    {
        // Arrange
        Formation::factory()->count(5)->create(['est_publiee' => true]);
        Formation::factory()->count(3)->create(['est_publiee' => false]);

        // Act
        $response = $this->getJson('/api/formations');

        // Assert
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'data',
                'meta' => [
                    'current_page',
                    'last_page',
                    'per_page',
                    'total',
                ],
            ])
            ->assertJson(['success' => true])
            ->assertJsonCount(5, 'data'); // Uniquement les publiées
    }

    #[Test]
    public function it_returns_formation_detail(): void
    {
        // Arrange
        $formation = Formation::factory()->create([
            'est_publiee' => true,
            'titre' => 'Formation Test',
        ]);

        // Act
        $response = $this->getJson("/api/formations/{$formation->id}");

        // Assert
        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'id' => $formation->id,
                    'titre' => 'Formation Test',
                ],
            ]);
    }

    #[Test]
    public function it_returns_404_for_nonexistent_formation(): void
    {
        // Act
        $response = $this->getJson('/api/formations/999999');

        // Assert
        $response->assertStatus(404)
            ->assertJson([
                'success' => false,
                'message' => 'Formation non trouvée',
            ]);
    }

    #[Test]
    public function it_returns_featured_formations(): void
    {
        // Arrange
        Formation::factory()->count(3)->create(['est_featured' => true, 'est_publiee' => true]);
        Formation::factory()->count(5)->create(['est_featured' => false, 'est_publiee' => true]);

        // Act
        $response = $this->getJson('/api/formations/featured');

        // Assert
        $response->assertStatus(200)
            ->assertJsonCount(3, 'data');
    }

    #[Test]
    public function it_searches_formations(): void
    {
        // Arrange
        Formation::factory()->create([
            'titre' => 'Laravel avancé',
            'est_publiee' => true,
        ]);
        Formation::factory()->create([
            'titre' => 'React débutant',
            'est_publiee' => true,
        ]);

        // Act
        $response = $this->getJson('/api/formations/search?q=laravel');

        // Assert
        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.titre', 'Laravel avancé');
    }

    #[Test]
    public function it_requires_authentication_for_enrollment(): void
    {
        // Arrange
        $formation = Formation::factory()->create(['est_publiee' => true]);

        // Act
        $response = $this->postJson("/api/formations/{$formation->id}/enroll");

        // Assert
        $response->assertStatus(401)
            ->assertJson([
                'success' => false,
                'message' => 'Non authentifié. Veuillez vous connecter.',
            ]);
    }

    #[Test]
    public function it_enrolls_authenticated_user(): void
    {
        // Arrange
        $user = User::factory()->create();
        $formation = Formation::factory()->create([
            'est_publiee' => true,
            'prix' => 0, // Gratuit
        ]);

        // Act
        $response = $this->actingAs($user)
            ->postJson("/api/formations/{$formation->id}/enroll");

        // Assert
        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Inscription réussie',
            ]);

        $this->assertDatabaseHas('inscriptions', [
            'user_id' => $user->id,
            'formation_id' => $formation->id,
        ]);
    }

    #[Test]
    public function it_prevents_double_enrollment(): void
    {
        // Arrange
        $user = User::factory()->create();
        $formation = Formation::factory()->create(['est_publiee' => true]);
        
        // Première inscription
        $this->actingAs($user)
            ->postJson("/api/formations/{$formation->id}/enroll");

        // Act - Seconde tentative
        $response = $this->actingAs($user)
            ->postJson("/api/formations/{$formation->id}/enroll");

        // Assert
        $response->assertStatus(400)
            ->assertJson([
                'success' => false,
                'message' => 'Déjà inscrit à cette formation',
            ]);
    }

    #[Test]
    public function it_requires_admin_role_to_create_formation(): void
    {
        // Arrange
        $user = User::factory()->create();

        // Act
        $response = $this->actingAs($user)
            ->postJson('/api/admin/formations', [
                'titre' => 'Nouvelle formation',
                'description' => 'Description',
            ]);

        // Assert - Forbidden car pas admin
        $response->assertStatus(403);
    }

    #[Test]
    public function it_allows_admin_to_create_formation(): void
    {
        // Arrange
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        
        $categorie = \App\Models\Categorie::factory()->create();

        // Act
        $response = $this->actingAs($admin)
            ->postJson('/api/admin/formations', [
                'titre' => 'Nouvelle formation',
                'description' => 'Description complète',
                'categorie_id' => $categorie->id,
                'niveau' => 'DEBUTANT',
                'prix' => 0,
                'badge' => 'FREE',
            ]);

        // Assert
        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'message' => 'Formation créée',
            ]);
    }

    #[Test]
    public function it_validates_required_fields_on_creation(): void
    {
        // Arrange
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        // Act
        $response = $this->actingAs($admin)
            ->postJson('/api/admin/formations', []);

        // Assert
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['titre', 'description', 'categorie_id', 'niveau']);
    }

    #[Test]
    public function it_allows_admin_to_update_formation(): void
    {
        // Arrange
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $formation = Formation::factory()->create(['titre' => 'Ancien titre']);

        // Act
        $response = $this->actingAs($admin)
            ->putJson("/api/admin/formations/{$formation->id}", [
                'titre' => 'Nouveau titre',
            ]);

        // Assert
        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'titre' => 'Nouveau titre',
                ],
            ]);
    }

    #[Test]
    public function it_allows_admin_to_delete_formation(): void
    {
        // Arrange
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $formation = Formation::factory()->create();

        // Act
        $response = $this->actingAs($admin)
            ->deleteJson("/api/admin/formations/{$formation->id}");

        // Assert
        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Formation supprimée',
            ]);

        $this->assertDatabaseMissing('formations', ['id' => $formation->id]);
    }

    #[Test]
    public function it_allows_admin_to_publish_formation(): void
    {
        // Arrange
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $formation = Formation::factory()->create(['est_publiee' => false]);

        // Act
        $response = $this->actingAs($admin)
            ->patchJson("/api/admin/formations/{$formation->id}/publish");

        // Assert
        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Formation publiée',
            ]);
    }
}
