<?php

namespace Database\Factories;

use App\Models\BaseEntity;
use App\Models\Lecon;
use App\Models\Quiz;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Quiz>
 */
class QuizFactory extends Factory
{
    protected $model = Quiz::class;

    public function definition(): array
    {
        return [
            'base_entity_id' => BaseEntity::factory()->state(['entity_type' => 'quiz']),
            'lecon_id' => Lecon::factory(),
            'titre' => fake()->sentence(3),
            'score_minimal' => 70,
        ];
    }
}
