<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Board>
 */
class BoardFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $size_rand = ['5.7', '6.2', '5.8', '5.9', '6.0', '6.1'];

        return [
            'brand' => fake()->company(),
            'size' => fake()->randomElement($size_rand),
        ];
    }
}
