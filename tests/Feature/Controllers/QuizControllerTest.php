<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers;

use App\Models\Lecon;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class QuizControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_returns_404_for_lecon_without_quiz(): void
    {
        $user = User::factory()->create();
        $lecon = Lecon::factory()->create();

        $response = $this->actingAs($user)
            ->getJson("/api/lecons/{$lecon->id}/quiz");

        $response->assertStatus(404)
            ->assertJson([
                'success' => false,
                'message' => 'Quiz non trouvé',
            ]);
    }

    #[Test]
    public function it_returns_quiz_for_lecon(): void
    {
        $user = User::factory()->create();
        $lecon = Lecon::factory()->create();
        $quiz = Quiz::factory()->create(['lecon_id' => $lecon->id]);

        $response = $this->actingAs($user)
            ->getJson("/api/lecons/{$lecon->id}/quiz");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => ['id' => $quiz->id],
            ]);
    }

    #[Test]
    public function it_requires_answers_to_submit_quiz(): void
    {
        $user = User::factory()->create();
        $quiz = Quiz::factory()->create();

        $response = $this->actingAs($user)
            ->postJson("/api/quizzes/{$quiz->id}/submit", []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['answers']);
    }

    #[Test]
    public function it_requires_auth_to_submit_quiz(): void
    {
        $quiz = Quiz::factory()->create();

        $response = $this->postJson("/api/quizzes/{$quiz->id}/submit", [
            'answers' => [],
        ]);

        $response->assertStatus(401);
    }

    #[Test]
    public function it_submits_quiz_with_answers(): void
    {
        $user = User::factory()->create();
        $quiz = Quiz::factory()->create(['score_minimal' => 70]);

        $response = $this->actingAs($user)
            ->postJson("/api/quizzes/{$quiz->id}/submit", [
                'answers' => [],
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Quiz soumis',
            ]);
    }
}
