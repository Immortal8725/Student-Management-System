<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\ClassRoom; // <--- ADD THIS LINE HERE

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Section>
 */
class SectionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['A', 'B', 'C', 'D', 'Science', 'Commerce', 'Arts']),
            'class_room_id' => ClassRoom::factory(),
        ];
    }
}