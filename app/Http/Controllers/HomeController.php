<?php

namespace App\Http\Controllers;

use App\Repositories\Contracts\BookRepositoryInterface;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __construct(private BookRepositoryInterface $books) {}

    public function __invoke(): View
    {
        return view('home', [
            'books' => $this->books->availableFeatured(),
        ]);
    }
}
