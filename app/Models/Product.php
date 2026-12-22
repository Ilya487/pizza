<?php

namespace App\Models;

use App\Enum\ProductType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Override;

class Product extends Model
{
    protected $guarded = [];

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    #[Override]
    protected function casts(): array
    {
        return [
            'type' => ProductType::class,
        ];
    }
}
