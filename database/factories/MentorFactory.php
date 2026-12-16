<?php

namespace Database\Factories;

use App\Enums\ClassesEnum;
use App\Models\Mentor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Mentor>
 */
class MentorFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'fullname' => fake()->name(),
            'instagram_username' => fake()->userName(),
            'image_url' => fake()->imageUrl(640, 480),
            'class' => fake()->randomElement(ClassesEnum::cases())->value,
        ];
    }
}
