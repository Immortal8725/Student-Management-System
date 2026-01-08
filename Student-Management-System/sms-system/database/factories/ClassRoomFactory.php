<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ClassRoomFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Grade ' . fake()->numberBetween(1, 12),
            'level' => fake()->numberBetween(1, 12),
            'academic_year_id' => \App\Models\AcademicYear::factory(),  // Use full namespace
        ];
    }
}