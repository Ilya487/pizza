<?php

namespace App\Http\Requests;

use App\Enum\ProductType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Override;

class IndexProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    #[Override]
    protected function prepareForValidation()
    {
        if (!$this->filled('search')) return;

        $this->merge([
            'search' => Str::lower($this->search)
        ]);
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
            'type' => ['nullable', Rule::enum(ProductType::class)],
            'search' => ['nullable', 'string']
        ];
    }
}
