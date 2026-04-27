<?php

namespace Database\Factories;

use App\Models\BaseEntity;
use App\Models\Lecon;
use App\Models\Module;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lecon>
 */
class LeconFactory extends Factory
{
    protected $model = Lecon::class;

    public function definition(): array
    {
        return [
            'base_entity_id' => BaseEntity::factory()->state(['entity_type' => 'lecon']),
            'module_id' => Module::factory(),
            'titre' => fake()->sentence(4),
            'contenu_texte' => fake()->paragraphs(2, true),
            'ordre' => fake()->numberBetween(1, 20),
            'status' => 'published',
        ];
    }

    public function draft(): self
    {
        return $this->state(fn () => ['status' => 'draft']);
    }
}
