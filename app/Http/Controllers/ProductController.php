<?php

namespace App\Http\Controllers;

use App\Filters\ProductFilter;
use App\Http\Requests\IndexProductRequest;
use App\Models\Product;

class ProductController extends Controller
{
    public function __construct(
        private ProductFilter $productFilter
    ) {}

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
