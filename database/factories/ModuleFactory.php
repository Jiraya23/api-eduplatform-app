<?php

namespace Database\Factories;

use App\Models\BaseEntity;
use App\Models\Formation;
use App\Models\Module;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Module>
 */
class ModuleFactory extends Factory
{
    protected $model = Module::class;

    public function definition(): array
    {
        return [
            'base_entity_id' => BaseEntity::factory()->state(['entity_type' => 'module']),
            'formation_id' => Formation::factory(),
            'titre' => fake()->sentence(3),
            'icone' => fake()->optional()->word(),
            'ordre' => fake()->numberBetween(1, 10),
        ];
    }
}
