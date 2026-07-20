<?php

namespace App\Http\Controllers;

use App\Actions\CreateRentalAction;
use App\DTO\RentalData;
use App\Enums\RentalPeriod;
use App\Http\Requests\StoreRentalRequest;
use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use RuntimeException;

class RentalController extends Controller
{
    public function store(StoreRentalRequest $request, Book $book, CreateRentalAction $createRental): RedirectResponse
    {
        try {
            $createRental->handle(new RentalData(
                user: $request->user(),
                book: $book,
                period: RentalPeriod::from($request->validated('period')),
            ));
        } catch (RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return redirect()->route('profile')->with('success', 'Аренда оформлена.');
    }
}
