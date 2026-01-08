<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    return [
        'admission_number' => 'STU' . fake()->unique()->numerify('#####'),
        'first_name' => fake()->firstName,
        'last_name' => fake()->lastName,
        'date_of_birth' => fake()->dateTimeBetween('-18 years', '-6 years'),
        'gender' => fake()->randomElement(['male', 'female', 'other']),
        'is_active' => true,
        'academic_year_id' => \App\Models\AcademicYear::inRandomOrder()->first()?->id,
        'section_id' => \App\Models\Section::inRandomOrder()->first()?->id,
    ];
}
}
