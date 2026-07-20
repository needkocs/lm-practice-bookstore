<?php

namespace App\Actions;

use App\Enums\RentalStatus;
use App\Models\Rental;

class MarkOverdueRentalsAction
{
    public function handle(): int
    {
        return Rental::query()
            ->where('status', RentalStatus::Active)
            ->where('ends_at', '<', now())
            ->update(['status' => RentalStatus::Overdue]);
    }
}
