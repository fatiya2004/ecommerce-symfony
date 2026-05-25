<?php

namespace App\DTO;

class ProductResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly string $description,
        public readonly float $sellPrice,
        public readonly ?string $image,
        public readonly ?string $categoryName
    ) {}
}
