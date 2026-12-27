<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->whenLoaded('product', fn() => $this->product->name),
            'product_id' => $this->whenLoaded('product', fn() => $this->product->id),
            'cost' => $this->cost,
            'qty' => $this->quantity,
            'total' => $this->total
        ];
    }
}
