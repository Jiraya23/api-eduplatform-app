<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers;

use App\Models\Inscription;
use App\Models\Lecon;
use App\Models\Module;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class LeconControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_requires_auth_to_view_lecon(): void
    {
        $lecon = Lecon::factory()->create();

        $response = $this->getJson("/api/lecons/{$lecon->id}");

        $response->assertStatus(401);
    }

    #[Test]
    public function it_returns_lecon_for_enrolled_user(): void
    {
        $user = User::factory()->create();
        $lecon = Lecon::factory()->create();

        Inscription::factory()->create([
            'user_id' => $user->id,
            'formation_id' => $lecon->module->formation_id,
        ]);

        $response = $this->actingAs($user)
            ->getJson("/api/lecons/{$lecon->id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => ['id' => $lecon->id],
            ]);
    }

    #[Test]
    public function it_returns_403_for_non_enrolled_user(): void
    {
        $user = User::factory()->create();
        $lecon = Lecon::factory()->create();

        $response = $this->actingAs($user)
            ->getJson("/api/lecons/{$lecon->id}");

        $response->assertStatus(403);
    }

    #[Test]
    public function it_returns_next_lecon(): void
    {
        $user = User::factory()->create();
        $module = Module::factory()->create();
        $lecon1 = Lecon::factory()->create(['module_id' => $module->id, 'ordre' => 1]);
        $lecon2 = Lecon::factory()->create(['module_id' => $module->id, 'ordre' => 2]);

        $response = $this->actingAs($user)
            ->getJson("/api/lecons/{$lecon1->id}/next");

        $response->assertStatus(200)
            ->assertJson(['success' => true]);
    }

    #[Test]
    public function it_returns_previous_lecon(): void
    {
        $user = User::factory()->create();
        $module = Module::factory()->create();
        $lecon1 = Lecon::factory()->create(['module_id' => $module->id, 'ordre' => 1]);
        $lecon2 = Lecon::factory()->create(['module_id' => $module->id, 'ordre' => 2]);

        $response = $this->actingAs($user)
            ->getJson("/api/lecons/{$lecon2->id}/previous");

        $response->assertStatus(200)
            ->assertJson(['success' => true]);
    }

    #[Test]
    public function it_marks_lecon_as_complete(): void
    {
        $user = User::factory()->create();
        $lecon = Lecon::factory()->create();

        Inscription::factory()->create([
            'user_id' => $user->id,
            'formation_id' => $lecon->module->formation_id,
        ]);

        $response = $this->actingAs($user)
            ->postJson("/api/lecons/{$lecon->id}/complete");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Leçon marquée comme complétée',
            ]);
    }
}
