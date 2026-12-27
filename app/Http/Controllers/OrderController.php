<?php

namespace App\Http\Controllers;

use App\Filters\OrderFilter;
use App\Http\Requests\IndexOrderRequest;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Support\Facades\Gate;

class OrderController extends Controller
{
    public function __construct(
        private OrderService $orderService,
        private OrderFilter $orderFilter
    ) {}

    public function index(IndexOrderRequest $request)
    {
        $builder = $request->user()->orders();
        $res = $this->orderFilter->apply($builder, $request);

        return $res->paginate()->toResourceCollection();
    }

    public function store(StoreOrderRequest $request)
    {
        $order = $this->orderService->createOrder(
            $request->user(),
            $request->getOrderProductsDto(),
            $request->getOrderDetailDto()
        );

        return $order->toResource();
    }

    public function show(Order $order)
    {
        Gate::authorize('view', $order);
        $order->load('items');
        return $order->toResource();
    }

    public function update(UpdateOrderRequest $request, Order $order)
    {
        //
    }
}
