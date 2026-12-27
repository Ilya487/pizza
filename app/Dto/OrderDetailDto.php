<?php

namespace App\Dto;

use DateTime;

class OrderDetailDto
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public readonly string $phone,
        public readonly string $email,
        public readonly string $address,
        public readonly DateTime $deliveryTime
    ) {}
}
