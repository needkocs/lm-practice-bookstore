<?php

namespace App\Http\Controllers;

use App\DTO\BookFilterData;
use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Repositories\Contracts\BookRepositoryInterface;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function __construct(private BookRepositoryInterface $books) {}

    public function __invoke(Request $request): View
    {
        return view('catalog.index', [
            'books' => $this->books->catalog(BookFilterData::fromRequest($request)),
            'authors' => Author::query()->orderBy('name')->get(),
            'categories' => Category::query()->orderBy('name')->get(),
            'years' => Book::query()->distinct()->orderByDesc('publication_year')->pluck('publication_year'),
            'filters' => $request->only(['category', 'author', 'year', 'sort']),
        ]);
    }
}
