<?php

namespace Database\Factories;

use App\Models\Achievement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Achievement>
 */
class AchievementFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'image_url' => fake()->imageUrl(640, 480),
            'description' => fake()->paragraph(),
            'year' => fake()->numberBetween(2020, now()->year),
        ];
    }
}
