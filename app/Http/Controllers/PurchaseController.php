<?php

namespace App\Http\Controllers;

use App\Actions\CreatePurchaseAction;
use App\DTO\PurchaseData;
use App\Http\Requests\StorePurchaseRequest;
use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use RuntimeException;

class PurchaseController extends Controller
{
    public function store(StorePurchaseRequest $request, Book $book, CreatePurchaseAction $createPurchase): RedirectResponse
    {
        try {
            $createPurchase->handle(new PurchaseData($request->user(), $book));
        } catch (RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return redirect()->route('profile')->with('success', 'Покупка выполнена.');
    }
}
