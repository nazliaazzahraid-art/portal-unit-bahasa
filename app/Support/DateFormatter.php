<?php

namespace App\Support;

use Carbon\CarbonInterface;

class DateFormatter
{
    private const MONTHS = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
        7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];

    public static function indonesianDate(mixed $date): string
    {
        if (! $date instanceof CarbonInterface) {
            return '';
        }

        return str_pad((string) $date->day, 2, '0', STR_PAD_LEFT).' '.self::MONTHS[$date->month].' '.$date->year;
    }
}
