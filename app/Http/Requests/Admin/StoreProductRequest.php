<?php

namespace App\Http\Requests\Admin;

use App\Enum\ProductType;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class StoreProductRequest extends FormRequest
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
            'name' => ['required', Rule::string()->max(255)],
            'description' => ['required', Rule::string()->max(255)],
            'price' => ['required', Rule::numeric()->greaterThan(0)->integer()],
            'type' => ['required', new Enum(ProductType::class)],
        ];
    }
}
