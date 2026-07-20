<?php

namespace App\Http\Controllers\Admin;

use App\Actions\CompleteRentalAction;
use App\Http\Controllers\Controller;
use App\Models\Rental;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class RentalController extends Controller
{
    public function index(): View
    {
        return view('admin.rentals.index', [
            'rentals' => Rental::with(['user', 'book.author'])->latest('starts_at')->paginate(15),
        ]);
    }

    public function complete(Rental $rental, CompleteRentalAction $completeRental): RedirectResponse
    {
        $completeRental->handle($rental);

        return redirect()->route('admin.rentals.index')->with('success', 'Аренда завершена.');
    }
}
