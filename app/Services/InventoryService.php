<?php

namespace App\Services;

use App\Enums\BookStatus;
use App\Models\Book;

class InventoryService
{
    public function reserveCopy(Book $book): void
    {
        $book->available_copies--;

        if ($book->available_copies <= 0) {
            $book->available_copies = 0;
            $book->status = BookStatus::Unavailable;
        }

        $book->save();
    }

    public function returnCopy(Book $book): void
    {
        $book->available_copies++;
        $book->status = BookStatus::Available;
        $book->save();
    }
}
