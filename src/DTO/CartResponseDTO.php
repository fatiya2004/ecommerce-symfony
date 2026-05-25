<?php

namespace App\DTO;

class CartResponseDTO
{
    /**
     * @param CartItemResponseDTO[] $items
     */
    public function __construct(
        public readonly array $items,
        public readonly float $total
    ) {}
}
