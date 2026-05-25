<?php

namespace App\DTO;

class CartItemResponseDTO
{
    public function __construct(
        public readonly int $productId,
        public readonly string $title,
        public readonly float $price,
        public readonly int $quantity,
        public readonly float $subTotal,
        public readonly ?string $image,
        public readonly ?string $categoryName
    ) {}
}
