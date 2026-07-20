<?php

namespace App\Enums;

enum RentalStatus: string
{
    case Active = 'active';
    case Completed = 'completed';
    case Overdue = 'overdue';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Активна',
            self::Completed => 'Завершена',
            self::Overdue => 'Просрочена',
        };
    }
}
