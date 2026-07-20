<?php

namespace App\Repositories;

use App\DTO\BookFilterData;
use App\Models\Book;
use App\Repositories\Contracts\BookRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class EloquentBookRepository implements BookRepositoryInterface
{
    public function availableFeatured(int $limit = 4): Collection
    {
        return Book::query()
            ->with(['author', 'category'])
            ->available()
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function catalog(BookFilterData $filters, int $perPage = 9): LengthAwarePaginator
    {
        $query = Book::query()->with(['author', 'category']);

        if ($filters->categoryId !== null) {
            $query->where('category_id', $filters->categoryId);
        }

        if ($filters->authorId !== null) {
            $query->where('author_id', $filters->authorId);
        }

        if ($filters->year !== null) {
            $query->where('publication_year', $filters->year);
        }

        match ($filters->sort) {
            'price_asc' => $query->orderBy('purchase_price'),
            'price_desc' => $query->orderByDesc('purchase_price'),
            'title' => $query->orderBy('title'),
            default => $query->latest(),
        };

        return $query->paginate($perPage)->withQueryString();
    }

    public function findForShow(Book $book): Book
    {
        return $book->load(['author', 'category']);
    }
}
