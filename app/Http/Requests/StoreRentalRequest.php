<?php

namespace App\Http\Requests;

use App\Enums\RentalPeriod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRentalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'period' => ['required', Rule::enum(RentalPeriod::class)],
            'confirmed' => ['accepted'],
        ];
    }
}
