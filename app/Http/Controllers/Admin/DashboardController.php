<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RentalStatus;
use App\Http\Controllers\Controller;
use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\Purchase;
use App\Models\Rental;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'booksCount' => Book::count(),
            'authorsCount' => Author::count(),
            'categoriesCount' => Category::count(),
            'purchasesCount' => Purchase::count(),
            'activeRentalsCount' => Rental::where('status', RentalStatus::Active)->count(),
            'overdueRentalsCount' => Rental::where('status', RentalStatus::Overdue)->count(),
        ]);
    }
}
