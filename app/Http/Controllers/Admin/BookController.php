<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBookRequest;
use App\Http\Requests\Admin\UpdateBookRequest;
use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index(): View
    {
        return view('admin.books.index', [
            'books' => Book::with(['author', 'category'])->latest()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.books.create', $this->formData());
    }

    public function store(StoreBookRequest $request): RedirectResponse
    {
        Book::create($this->validatedBookData($request));

        return redirect()->route('admin.books.index')->with('success', 'Книга добавлена.');
    }

    public function edit(Book $book): View
    {
        return view('admin.books.edit', [
            ...$this->formData(),
            'book' => $book->load(['author', 'category']),
        ]);
    }

    public function update(UpdateBookRequest $request, Book $book): RedirectResponse
    {
        $book->update($this->validatedBookData($request, $book));

        return redirect()->route('admin.books.index')->with('success', 'Книга изменена.');
    }

    public function destroy(Book $book): RedirectResponse
    {
        if ($book->cover_path !== null) {
            Storage::disk('public')->delete($book->cover_path);
        }

        $book->delete();

        return redirect()->route('admin.books.index')->with('success', 'Книга удалена.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(): array
    {
        return [
            'authors' => Author::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedBookData(StoreBookRequest|UpdateBookRequest $request, ?Book $book = null): array
    {
        $data = $request->validated();

        if ($request->hasFile('cover')) {
            if ($book?->cover_path !== null) {
                Storage::disk('public')->delete($book->cover_path);
            }

            $data['cover_path'] = $request->file('cover')->store('covers', 'public');
        }

        unset($data['cover']);

        return $data;
    }
}
