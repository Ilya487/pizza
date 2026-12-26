<?php

namespace App\Services;

use App\Dto\OrderDetailDto;
use App\Dto\OrderProductDto;
use App\Enum\ProductType;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use DomainException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class OrderService
{
    private const int MAX_PIZZA_COUNT = 10;
    private const int MAX_DRINK_COUNT = 20;

    public function __construct() {}

    /**
     * @param Collection<int, OrderProductDto> $orderProducts
     */
    public function createOrder(User $user, Collection $orderProducts, OrderDetailDto $orderDetail): Order
    {
        $productIdQtyArr = $orderProducts->pluck('qty', 'productId')->all();

        $productIds = $orderProducts->map(fn($item) => $item->productId);
        $products = Product::whereIn('id', $productIds)->get();
        $this->validateProductsCount($products, $productIdQtyArr);

        $orderItems = $products->map(fn($product) => new OrderItem([
            'cost' => $product->price,
            'quantity' => $productIdQtyArr[$product->id],
            'product_id' => $product->id
        ]));

        $orderSum = $orderItems->sum('total');

        return DB::transaction(function () use ($orderDetail, $orderItems, $orderSum, $user) {
            $order = $user->orders()->create([
                'phone' => $orderDetail->phone,
                'email' => $orderDetail->email,
                'address' => $orderDetail->address,
                'delivery_time' => $orderDetail->deliveryTime,
                'total_amount' => $orderSum,
            ]);

            $order->items()->saveMany($orderItems);
            return $order;
        });
    }

    /**
     * @param Collection<int, Product> $products
     */
    private function validateProductsCount(Collection $products, array $productIdQtyArr): void
    {
        $pizzaCount = 0;
        $drinkCount = 0;

        $products->each(function ($product) use (&$drinkCount, &$pizzaCount, $productIdQtyArr) {
            if ($product->type === ProductType::PIZZA) $pizzaCount += $productIdQtyArr[$product->id];
            if ($product->type === ProductType::DRINK) $drinkCount += $productIdQtyArr[$product->id];
        });

        if ($pizzaCount > self::MAX_PIZZA_COUNT)
            throw new DomainException('exceeded max pizzas count');
        if ($drinkCount > self::MAX_DRINK_COUNT)
            throw new DomainException('exceeded max drinks count');
    }
}
