<?php

namespace App\Filament\Widgets;

use App\Models\AcademicYear;
use App\Models\Student;
use App\Models\ClassRoom;
use App\Models\Attendance;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = -2; // Shows near top

    protected function getStats(): array
    {
        $currentYear = AcademicYear::where('is_current', true)->first();

        $totalStudents = Student::count();

        $presentToday = Attendance::where('date', today())
            ->where('status', 'present')
            ->count();

        $totalToday = Attendance::where('date', today())->count();

        $attendanceRate = $totalToday > 0 ? round(($presentToday / $totalToday) * 100) : 0;

        return [
            Stat::make('Total Students', $totalStudents)
                ->description('All enrolled')
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),

            Stat::make('Current Academic Year', $currentYear?->name ?? 'None set')
                ->description('Active year')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('primary'),

            Stat::make('Total Classes', ClassRoom::count())
                ->description('Across all years')
                ->descriptionIcon('heroicon-m-building-library')
                ->color('warning'),

            Stat::make("Today's Attendance", "{$presentToday}/{$totalToday}")
                ->description("{$attendanceRate}% present today")
                ->descriptionIcon('heroicon-m-check-circle')
                ->color($attendanceRate >= 90 ? 'success' : ($attendanceRate >= 70 ? 'warning' : 'danger')),
        ];
    }
}