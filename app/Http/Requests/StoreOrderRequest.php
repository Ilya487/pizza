<?php

namespace App\Http\Requests;

use App\Dto\OrderDetailDto;
use App\Dto\OrderProductDto;
use DateTime;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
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
            'phone' => ['required', 'regex:/^89\d{9}$/'],
            'email' => ['required', 'email'],
            'address' => ['required', 'max:500'],
            'deliveryTime' => ['required', Rule::date()->after(now()->plus(hours: 1))],
            'products' => ['required', 'array', 'min:1'],
            'products.*.productId' => ['required', 'distinct', 'integer', 'min:1',],
            'products.*.qty' => ['required', 'integer', 'min:1'],
        ];
    }

    public function getOrderDetailDto(): OrderDetailDto
    {
        return new OrderDetailDto(
            $this->phone,
            $this->email,
            $this->address,
            new DateTime($this->deliveryTime),
        );
    }

    /**
     * @return Collection<int, OrderProductDto>
     */
    public function getOrderProductsDto(): Collection
    {
        return collect($this->products)
            ->map(fn($item) => new OrderProductDto($item['productId'], $item['qty']));
    }
}
