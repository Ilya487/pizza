<?php

namespace App\Models;

use App\Enum\OrderStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Override;

class Order extends Model
{
    protected $guarded = [];
    protected $attributes = [
        'status' => OrderStatus::IN_WORK,
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    #[Override]
    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class
        ];
    }
}
