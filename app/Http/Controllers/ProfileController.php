<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user()->load([
            'purchases.book.author',
            'purchases.book.category',
            'rentals.book.author',
            'rentals.book.category',
        ]);

        return view('profile.show', ['user' => $user]);
    }
}
