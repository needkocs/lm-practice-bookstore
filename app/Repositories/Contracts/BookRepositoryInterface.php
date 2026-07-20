<?php

namespace App\Repositories\Contracts;

use App\DTO\BookFilterData;
use App\Models\Book;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface BookRepositoryInterface
{
    public function availableFeatured(int $limit = 4): Collection;

    public function catalog(BookFilterData $filters, int $perPage = 9): LengthAwarePaginator;

    public function findForShow(Book $book): Book;
}
