<?php

namespace Database\Factories;

use App\Models\BaseEntity;
use App\Models\Categorie;
use App\Models\Formation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Formation>
 */
class FormationFactory extends Factory
{
    protected $model = Formation::class;

    public function definition(): array
    {
        $titre = fake()->sentence(3);
        
        return [
            'base_entity_id' => BaseEntity::factory(),
            'categorie_id' => Categorie::factory(),
            'titre' => $titre,
            'description' => fake()->paragraph(3),
            'description_detaillee' => fake()->paragraphs(2, true),
            'image_url' => fake()->optional(0.7)->imageUrl(800, 600, 'education'),
            'niveau' => fake()->randomElement(['DEBUTANT', 'INTERMEDIAIRE', 'AVANCE']),
            'duree_estimee' => fake()->optional()->randomElement(['4h', '8h', '12h', '20h']),
            'prix' => fake()->randomElement([0, 29.99, 49.99, 99.99]),
            'badge' => fake()->randomElement(['FREE', 'BESTSELLER', 'NEW', 'POPULAR']),
            'instructor' => fake()->name(),
            'instructor_role' => fake()->optional()->jobTitle(),
            'est_publiee' => fake()->boolean(80), // 80% publiées
            'est_featured' => fake()->boolean(20), // 20% en vedette
        ];
    }

    /**
     * State: Formation publiée
     */
    public function published(): self
    {
        return $this->state(fn () => [
            'est_publiee' => true,
        ]);
    }

    /**
     * State: Formation non publiée
     */
    public function unpublished(): self
    {
        return $this->state(fn () => [
            'est_publiee' => false,
        ]);
    }

    /**
     * State: Formation gratuite
     */
    public function free(): self
    {
        return $this->state(fn () => [
            'prix' => 0,
            'badge' => 'FREE',
        ]);
    }

    /**
     * State: Formation en vedette
     */
    public function featured(): self
    {
        return $this->state(fn () => [
            'est_featured' => true,
            'est_publiee' => true,
        ]);
    }
}
