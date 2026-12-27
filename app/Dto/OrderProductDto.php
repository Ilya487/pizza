<?php

namespace App\Dto;

class OrderProductDto
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public readonly int $productId,
        public readonly int $qty,
    ) {}
}
