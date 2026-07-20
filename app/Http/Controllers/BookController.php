<?php

namespace App\Http\Controllers;

use App\Enums\RentalPeriod;
use App\Models\Book;
use App\Repositories\Contracts\BookRepositoryInterface;
use Illuminate\Contracts\View\View;

class BookController extends Controller
{
    public function __construct(private BookRepositoryInterface $books) {}

    public function show(Book $book): View
    {
        return view('books.show', [
            'book' => $this->books->findForShow($book),
            'rentalPeriods' => RentalPeriod::cases(),
        ]);
    }
}
