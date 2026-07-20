<?php

namespace App\Actions;

use App\DTO\RentalData;
use App\Models\Rental;
use App\Services\InventoryService;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CreateRentalAction
{
    public function __construct(private InventoryService $inventoryService) {}

    public function handle(RentalData $data): Rental
    {
        return DB::transaction(function () use ($data): Rental {
            $book = $data->book->newQuery()->lockForUpdate()->findOrFail($data->book->id);

            if (! $book->isAvailable()) {
                throw new RuntimeException('Книга недоступна для аренды.');
            }

            $startedAt = now();

            $rental = Rental::create([
                'user_id' => $data->user->id,
                'book_id' => $book->id,
                'period' => $data->period,
                'price' => $book->rentalPriceFor($data->period),
                'starts_at' => $startedAt,
                'ends_at' => $data->period->addTo($startedAt),
            ]);

            $this->inventoryService->reserveCopy($book);

            return $rental;
        });
    }
}
