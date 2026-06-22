<?php

namespace Database\Factories;

use App\Models\Game;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Game>
 */
class GameFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->word(),
            'genre' => fake()->randomElement([
                'RPG',
                'Ação',
                'Terror',
                'Estratégia',
                'FPS'
            ]),
            'description' => fake()->paragraph(),
            'realease_date' => fake()->date(),
            'rating' => fake()->numberBetween(1,5)
        ];
    }
}
