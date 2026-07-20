<?php

namespace App\DTO;

use Illuminate\Http\Request;

final readonly class BookFilterData
{
    public function __construct(
        public ?int $categoryId,
        public ?int $authorId,
        public ?int $year,
        public string $sort,
    ) {}

    public static function fromRequest(Request $request): self
    {
        $sort = in_array($request->string('sort')->toString(), ['newest', 'price_asc', 'price_desc', 'title'], true)
            ? $request->string('sort')->toString()
            : 'newest';

        return new self(
            categoryId: $request->integer('category') ?: null,
            authorId: $request->integer('author') ?: null,
            year: $request->integer('year') ?: null,
            sort: $sort,
        );
    }
}
