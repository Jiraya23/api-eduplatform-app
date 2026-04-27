<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers;

use App\Models\Formation;
use App\Models\Inscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class InscriptionControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_requires_auth_to_enroll(): void
    {
        $formation = Formation::factory()->create(['est_publiee' => true]);

        $response = $this->postJson('/api/inscriptions', [
            'formation_id' => $formation->id,
            'agree_terms' => true,
        ]);

        $response->assertStatus(401);
    }

    #[Test]
    public function it_enrolls_user_via_inscription_endpoint(): void
    {
        $user = User::factory()->create();
        $formation = Formation::factory()->create(['est_publiee' => true]);

        $response = $this->actingAs($user)
            ->postJson('/api/inscriptions', [
                'formation_id' => $formation->id,
                'agree_terms' => true,
            ]);

        $response->assertStatus(201)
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
    public function it_requires_agree_terms_to_enroll(): void
    {
        $user = User::factory()->create();
        $formation = Formation::factory()->create(['est_publiee' => true]);

        $response = $this->actingAs($user)
            ->postJson('/api/inscriptions', [
                'formation_id' => $formation->id,
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['agree_terms']);
    }

    #[Test]
    public function it_returns_my_formations(): void
    {
        $user = User::factory()->create();
        Inscription::factory()->count(2)->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)
            ->getJson('/api/me/formations');

        $response->assertStatus(200)
            ->assertJson(['success' => true]);
    }

    #[Test]
    public function it_returns_my_stats(): void
    {
        $user = User::factory()->create();
        Inscription::factory()->count(2)->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)
            ->getJson('/api/me/stats');

        $response->assertStatus(200)
            ->assertJson(['success' => true])
            ->assertJsonStructure([
                'data' => ['total_formations', 'completed', 'in_progress', 'average_progress'],
            ]);
    }

    #[Test]
    public function it_unenrolls_user(): void
    {
        $user = User::factory()->create();
        $inscription = Inscription::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)
            ->deleteJson("/api/inscriptions/{$inscription->formation_id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Désinscription réussie',
            ]);
    }

    #[Test]
    public function it_allows_admin_to_list_formation_inscriptions(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $formation = Formation::factory()->create();
        Inscription::factory()->count(3)->create(['formation_id' => $formation->id]);

        $response = $this->actingAs($admin)
            ->getJson("/api/admin/formations/{$formation->id}/inscriptions");

        $response->assertStatus(200)
            ->assertJson(['success' => true]);
    }
}
