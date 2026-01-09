<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Academic Years
        AcademicYear::factory(5)->create();
        $academicYears = AcademicYear::all();

        // 2. Create ClassRooms AND assign them to $classRooms variable
        $classRooms = ClassRoom::factory(20) // <--- ADDED $classRooms = 
            ->recycle($academicYears)
            ->create();

        // 3. Create Sections (now $classRooms exists and can be used)
        $sections = Section::factory(60)
            ->recycle($classRooms)
            ->recycle($academicYears)
            ->create();

        // 4. Create Subjects
        Subject::factory(30)
            ->recycle($academicYears)
            ->create();

        // 5. Create Students
        Student::factory(200)
            ->recycle($sections)
            ->recycle($classRooms)
            ->create();

        // 6. Create Teachers
        Teacher::factory(50)
            ->recycle($academicYears)
            ->create();

        Attendance::factory(500)
            ->create();  // 500 random attendance records
    }
}