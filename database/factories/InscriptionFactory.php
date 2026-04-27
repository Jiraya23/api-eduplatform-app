<?php

namespace Database\Factories;

use App\Models\BaseEntity;
use App\Models\Formation;
use App\Models\Inscription;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Inscription>
 */
class InscriptionFactory extends Factory
{
    protected $model = Inscription::class;

    public function definition(): array
    {
        return [
            'base_entity_id' => BaseEntity::factory(),
            'user_id' => User::factory(),
            'formation_id' => Formation::factory(),
            'date_inscription' => fake()->dateTimeBetween('-6 months', 'now'),
            'completion_pourcentage' => fake()->randomElement([0, 10, 25, 50, 75, 100]),
            'date_derniere_activite' => fake()->optional()->dateTimeBetween('-1 month', 'now'),
        ];
    }

    /**
     * State: Inscription complétée
     */
    public function completed(): self
    {
        return $this->state(fn () => [
            'completion_pourcentage' => 100,
            'date_derniere_activite' => fake()->dateTimeBetween('-1 week', 'now'),
        ]);
    }

    /**
     * State: Inscription en cours
     */
    public function inProgress(): self
    {
        return $this->state(fn () => [
            'completion_pourcentage' => fake()->numberBetween(1, 99),
        ]);
    }
}
