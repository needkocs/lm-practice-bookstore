<?php

namespace App\Enums;

enum RentalPeriod: string
{
    case TwoWeeks = 'two_weeks';
    case OneMonth = 'one_month';
    case ThreeMonths = 'three_months';

    public function label(): string
    {
        return match ($this) {
            self::TwoWeeks => '2 недели',
            self::OneMonth => '1 месяц',
            self::ThreeMonths => '3 месяца',
        };
    }

    public function addTo(\DateTimeInterface $date): \DateTimeInterface
    {
        $carbon = \Illuminate\Support\Carbon::instance($date);

        return match ($this) {
            self::TwoWeeks => $carbon->copy()->addWeeks(2),
            self::OneMonth => $carbon->copy()->addMonth(),
            self::ThreeMonths => $carbon->copy()->addMonths(3),
        };
    }
}
