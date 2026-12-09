<?php

namespace Database\Factories;

use App\Models\Collection;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Collection>
 */
class CollectionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'creator' => fake()->name(),
            'price_eth' => fake()->randomFloat(4, 0.1, 5),
            'image' => null,
            'collection' => fake()->randomElement(['Solar System', 'Deep Space', 'Constellations', 'Cosmic Phenomena']),
            'description' => fake()->paragraph(),
        ];
    }
}
