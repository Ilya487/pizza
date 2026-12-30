<?php

namespace App\Http\Requests\Admin;

use App\Service\ProductImageService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;
use Illuminate\Validation\Validator;

class StoreProductImageRequest extends FormRequest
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
            'files' => ['required', 'array', 'min:1', 'max:4'],
            'files.*' => ['required', File::image()->max(2 * 1024)->types(['jpg', 'jpeg', 'png', 'webp'])],
        ];
    }

    public function after(ProductImageService $productImageService): array
    {
        return [
            function (Validator $validator) use ($productImageService) {
                if ($validator->errors()->isNotEmpty()) return;

                $imagesCount = count($this->file('files'));
                $product = $this->route('product');

                if (!$productImageService->canUpload($product, $imagesCount)) {
                    $validator->errors()->add('files', "exceed product images limit (max {$productImageService->getImagesLimit()})");
                }
            }
        ];
    }
}
