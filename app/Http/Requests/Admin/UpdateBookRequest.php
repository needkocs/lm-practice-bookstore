<?php

namespace App\Http\Requests\Admin;

use App\Enums\BookStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'author_id' => ['required', 'integer', 'exists:authors,id'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'publication_year' => ['required', 'integer', 'min:1000', 'max:'.now()->year],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'rental_price_two_weeks' => ['required', 'numeric', 'min:0'],
            'rental_price_one_month' => ['required', 'numeric', 'min:0'],
            'rental_price_three_months' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::enum(BookStatus::class)],
            'available_copies' => ['required', 'integer', 'min:0'],
        ];
    }
}
