<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'orderDetail' => [
                "phone" => $this->phone,
                "email" => $this->email,
                "address" => $this->address,
                "deliveryTime" => $this->delivery_time
            ],
            'totalAmount' => $this->total_amount,
            'status' => $this->status,
            'createdAt' => $this->created_at,
            'items' => OrderItemResource::collection($this->whenLoaded('items'))
        ];
    }
}
