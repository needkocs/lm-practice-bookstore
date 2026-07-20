<?php

namespace App\Enums;

enum BookStatus: string
{
    case Available = 'available';
    case Unavailable = 'unavailable';

    public function label(): string
    {
        return match ($this) {
            self::Available => 'Доступна',
            self::Unavailable => 'Недоступна',
        };
    }
}
