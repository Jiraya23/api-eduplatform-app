<?php

namespace Database\Factories;

use App\Models\BaseEntity;
use App\Models\Categorie;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Categorie>
 */
class CategorieFactory extends Factory
{
    protected $model = Categorie::class;

    public function definition(): array
    {
        $nom = fake()->unique()->words(2, true);
        
        return [
            'base_entity_id' => BaseEntity::factory(),
            'nom' => ucfirst($nom),
            'slug' => Str::slug($nom),
            'description' => fake()->optional(0.8)->paragraph(),
        ];
    }
}
