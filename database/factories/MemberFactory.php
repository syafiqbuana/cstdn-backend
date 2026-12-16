<?php

namespace Database\Factories;

use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Member>
 */
class MemberFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'fullname' => fake()->name(),
            'instagram_username' => fake()->userName(),
            'github_username' => null,
            'order' => fake()->unique()->numberBetween(1, 100000),
            'image_url' => fake()->imageUrl(640, 480),
            'motto' => fake()->sentence(),
        ];
    }
}
