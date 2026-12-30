<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductImageRequest;
use App\Models\Product;
use App\Models\ProductImage;
use App\Service\ProductImageService;

class ProductImageController extends Controller
{
    public function __construct(
        private ProductImageService $productImageService
    ) {}

    public function store(StoreProductImageRequest $request, Product $product)
    {
        $this->productImageService->attachImages($product, $request->file('files'));
    }

    public function update(Product $product, ProductImage $image)
    {
        return $this->productImageService->setMainImage($image)->toResource();
    }

    public function destroy(Product $product, ProductImage $image)
    {
        $this->productImageService->deleteImage($image);
        return response()->noContent();
    }
}
