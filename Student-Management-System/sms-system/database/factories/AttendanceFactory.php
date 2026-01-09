<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Attendance>
 */
class AttendanceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    return [
        'student_id' => \App\Models\Student::inRandomOrder()->first()?->id,
        'academic_year_id' => \App\Models\AcademicYear::inRandomOrder()->first()?->id,
        'section_id' => \App\Models\Section::inRandomOrder()->first()?->id,
        'date' => fake()->dateTimeBetween('-3 months', 'now'),
        'status' => fake()->randomElement(['present', 'absent', 'late', 'excused']),
        'note' => fake()->optional(0.3)->sentence,
    ];
}
}
