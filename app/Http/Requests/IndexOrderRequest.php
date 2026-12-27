<?php

namespace App\Http\Requests;

use App\Enum\OrderStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'fromPrice' => ['nullable', 'integer', 'min:0'],
            'toPrice' => ['nullable', 'integer', 'min:0'],
            'startDate' => ['nullable', Rule::date()->format('Y-m-d')],
            'endDate' => ['nullable', Rule::date()->format('Y-m-d')],
            'status' => ['nullable', Rule::enum(OrderStatus::class)],
        ];
    }
}
