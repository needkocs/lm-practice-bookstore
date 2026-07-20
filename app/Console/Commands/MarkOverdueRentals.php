<?php

namespace App\Console\Commands;

use App\Actions\MarkOverdueRentalsAction;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('rentals:mark-overdue')]
#[Description('Mark active rentals as overdue after their end date')]
class MarkOverdueRentals extends Command
{
    public function handle(MarkOverdueRentalsAction $markOverdueRentals): int
    {
        $count = $markOverdueRentals->handle();

        $this->info("Marked {$count} rentals as overdue.");

        return self::SUCCESS;
    }
}
