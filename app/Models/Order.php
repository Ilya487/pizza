<?php

namespace App\Models;

use App\Enum\OrderStatus;
use DomainException;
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

    public function changeStatus(OrderStatus $status)
    {
        if ($this->status === OrderStatus::RECEIVED)
            throw new DomainException('cant change status of ready order');
        if ($this->status === OrderStatus::IN_WORK && $status !== OrderStatus::DELIVERY)
            throw new DomainException('incorrect status');
        if ($this->status === OrderStatus::DELIVERY && $status !== OrderStatus::RECEIVED)
            throw new DomainException('incorrect status');
        $this->status = $status;
    }

    #[Override]
    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class
        ];
    }
}
