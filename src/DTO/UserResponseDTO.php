<?php

namespace App\DTO;

class UserResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly string $email,
        public readonly array $roles
    ) {}
}
