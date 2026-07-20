<?php

namespace App\Actions;

use App\Enums\RentalStatus;
use App\Models\Rental;
use App\Services\InventoryService;
use Illuminate\Support\Facades\DB;

class CompleteRentalAction
{
    public function __construct(private InventoryService $inventoryService) {}

    public function handle(Rental $rental): Rental
    {
        return DB::transaction(function () use ($rental): Rental {
            $rental->load('book');

            if ($rental->status !== RentalStatus::Completed) {
                $rental->update(['status' => RentalStatus::Completed]);
                $this->inventoryService->returnCopy($rental->book);
            }

            return $rental;
        });
    }
}
