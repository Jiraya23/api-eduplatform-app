<?php

namespace Database\Factories;

use App\Models\BaseEntity;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BaseEntity>
 */
class BaseEntityFactory extends Factory
{
    protected $model = BaseEntity::class;

    public function definition(): array
    {
        return [
            'entity_type' => fake()->randomElement([
                'formation',
                'categorie',
                'user',
                'inscription',
                'lecon',
            ]),
            'is_active' => true,
            'created_by' => null, // Système
            'updated_by' => null,
        ];
    }

    /**
     * State: Inactif
     */
    public function inactive(): self
    {
        return $this->state(fn () => [
            'is_active' => false,
        ]);
    }

    /**
     * State: Avec créateur
     */
    public function withCreator(int $userId): self
    {
        return $this->state(fn () => [
            'created_by' => $userId,
            'updated_by' => $userId,
        ]);
    }
}
