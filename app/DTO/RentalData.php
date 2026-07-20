<?php

namespace App\DTO;

use App\Enums\RentalPeriod;
use App\Models\Book;
use App\Models\User;

final readonly class RentalData
{
    public function __construct(
        public User $user,
        public Book $book,
        public RentalPeriod $period,
    ) {}
}
