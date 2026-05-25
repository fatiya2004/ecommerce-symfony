<?php

namespace App\DTO;

class AddToCartRequestDTO
{
    public function __construct(
        public readonly int $productId,
        public readonly int $quantity
    ) {}
}
