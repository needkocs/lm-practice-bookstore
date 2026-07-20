<?php

namespace App\DTO;

use App\Models\Book;
use App\Models\User;

final readonly class PurchaseData
{
    public function __construct(
        public User $user,
        public Book $book,
    ) {}
}
