<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AcademicYearFactory extends Factory
{
    protected static $yearOffset = 0;

    public function definition(): array
    {
        $startYear = 2010 + self::$yearOffset;
        self::$yearOffset++; // Every new record gets next year

        return [
            'name' => "{$startYear}-" . ($startYear + 1),
            'start_date' => "{$startYear}-04-01",
            'end_date' => ($startYear + 1) . "-03-31",
            'is_current' => $startYear === date('Y'),
        ];
    }
}