<?php

namespace App\Actions;

use App\DTO\PurchaseData;
use App\Models\Purchase;
use App\Services\InventoryService;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CreatePurchaseAction
{
    public function __construct(private InventoryService $inventoryService) {}

    public function handle(PurchaseData $data): Purchase
    {
        return DB::transaction(function () use ($data): Purchase {
            $book = $data->book->newQuery()->lockForUpdate()->findOrFail($data->book->id);

            if (! $book->isAvailable()) {
                throw new RuntimeException('Книга недоступна для покупки.');
            }

            $purchase = Purchase::create([
                'user_id' => $data->user->id,
                'book_id' => $book->id,
                'price' => $book->purchase_price,
                'purchased_at' => now(),
            ]);

            $this->inventoryService->reserveCopy($book);

            return $purchase;
        });
    }
}
