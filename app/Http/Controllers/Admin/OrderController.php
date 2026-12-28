<?php

namespace App\Http\Controllers\Admin;

use App\Enum\OrderStatus;
use App\Filters\OrderFilter;
use App\Http\Controllers\Controller;
use App\Http\Requests\IndexOrderRequest;
use App\Http\Requests\Admin\UpdateOrderRequest;
use App\Models\Order;
use App\Services\OrderService;

class OrderController extends Controller
{
    public function __construct(
        private OrderFilter $orderFilter,
        private OrderService $orderService
    ) {}

    public function index(IndexOrderRequest $indexOrderRequest)
    {
        $orders = $this->orderFilter->apply(Order::query(), $indexOrderRequest);
        return $orders->paginate()->toResourceCollection();
    }

    public function show(Order $order)
    {
        return $order->toResource();
    }

    public function update(UpdateOrderRequest $request, Order $order)
    {
        $newStatus = $request->enum('status', OrderStatus::class);
        $this->orderService->changeStatus($order, $newStatus);
        return $order->toResource();
    }
}
