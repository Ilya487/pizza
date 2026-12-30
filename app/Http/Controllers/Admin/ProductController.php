<?php

namespace App\Http\Controllers\Admin;

use App\Filters\ProductFilter;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Http\Requests\IndexProductRequest;
use App\Models\Product;

class ProductController extends Controller
{
    public function __construct(
        private ProductFilter $productFilter
    ) {}

    public function store(StoreProductRequest $request)
    {
        $product = Product::create($request->validated());
        return $product->toResource();
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $product->update($request->validated());
        return $product->toResource();
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return response()->noContent();
    }

    public function index(IndexProductRequest $request)
    {
        $products = $this->productFilter->apply(Product::query(), $request);
        $products->with('images');

        return $products->paginate()->toResourceCollection();
    }

    public function show(Product $product)
    {
        $product->load('images');
        return $product->toResource();
    }
}
