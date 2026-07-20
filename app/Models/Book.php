<?php

namespace App\Models;

use App\Enums\BookStatus;
use App\Enums\RentalPeriod;
use Database\Factories\BookFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'author_id',
    'category_id',
    'title',
    'description',
    'publication_year',
    'cover_path',
    'purchase_price',
    'rental_price_two_weeks',
    'rental_price_one_month',
    'rental_price_three_months',
    'status',
    'available_copies',
])]
class Book extends Model
{
    /** @use \Illuminate\Database\Eloquent\Factories\HasFactory<BookFactory> */
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    protected $attributes = [
        'status' => BookStatus::Available->value,
        'available_copies' => 1,
    ];

    protected function casts(): array
    {
        return [
            'purchase_price' => 'decimal:2',
            'rental_price_two_weeks' => 'decimal:2',
            'rental_price_one_month' => 'decimal:2',
            'rental_price_three_months' => 'decimal:2',
            'status' => BookStatus::class,
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query
            ->where('status', BookStatus::Available)
            ->where('available_copies', '>', 0);
    }

    public function isAvailable(): bool
    {
        return $this->status === BookStatus::Available && $this->available_copies > 0;
    }

    public function rentalPriceFor(RentalPeriod $period): string
    {
        return match ($period) {
            RentalPeriod::TwoWeeks => $this->rental_price_two_weeks,
            RentalPeriod::OneMonth => $this->rental_price_one_month,
            RentalPeriod::ThreeMonths => $this->rental_price_three_months,
        };
    }

    public function minimumRentalPrice(): string
    {
        return min(
            (float) $this->rental_price_two_weeks,
            (float) $this->rental_price_one_month,
            (float) $this->rental_price_three_months,
        );
    }

    public function coverUrl(): ?string
    {
        return $this->cover_path ? Storage::disk('public')->url($this->cover_path) : null;
    }
}
