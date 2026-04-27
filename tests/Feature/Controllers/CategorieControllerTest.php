<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers;

use App\Models\Categorie;
use App\Models\Formation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class CategorieControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_returns_active_categories(): void
    {
        Categorie::factory()->count(3)->create();

        $response = $this->getJson('/api/categories');

        $response->assertStatus(200)
            ->assertJson(['success' => true])
            ->assertJsonStructure([
                'data' => [['id', 'nom', 'slug']],
            ]);
    }

    #[Test]
    public function it_returns_formations_by_categorie(): void
    {
        $categorie = Categorie::factory()->create();
        Formation::factory()->count(2)->create([
            'categorie_id' => $categorie->id,
            'est_publiee' => true,
        ]);

        $response = $this->getJson("/api/categories/{$categorie->id}/formations");

        $response->assertStatus(200)
            ->assertJson(['success' => true])
            ->assertJsonStructure(['data', 'meta']);
    }

    #[Test]
    public function it_requires_admin_to_create_categorie(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/admin/categories', [
                'nom' => 'Test',
                'slug' => 'test',
            ]);

        $response->assertStatus(403);
    }

    #[Test]
    public function it_allows_admin_to_create_categorie(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)
            ->postJson('/api/admin/categories', [
                'nom' => 'Programmation',
                'slug' => 'programmation',
                'description' => 'Cours de programmation',
            ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'message' => 'Catégorie créée',
            ]);

        $this->assertDatabaseHas('categories', ['slug' => 'programmation']);
    }

    #[Test]
    public function it_validates_required_fields_on_categorie_creation(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)
            ->postJson('/api/admin/categories', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['nom', 'slug']);
    }

    #[Test]
    public function it_allows_admin_to_update_categorie(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $categorie = Categorie::factory()->create(['nom' => 'Ancien nom']);

        $response = $this->actingAs($admin)
            ->putJson("/api/admin/categories/{$categorie->id}", [
                'nom' => 'Nouveau nom',
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Catégorie mise à jour',
            ]);
    }

    #[Test]
    public function it_allows_admin_to_delete_categorie(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $categorie = Categorie::factory()->create();

        $response = $this->actingAs($admin)
            ->deleteJson("/api/admin/categories/{$categorie->id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Catégorie supprimée',
            ]);

        $this->assertDatabaseMissing('categories', ['id' => $categorie->id]);
    }
}
