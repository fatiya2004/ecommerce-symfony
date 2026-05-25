<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class RegisterUserRequestDTO
{
    #[Assert\NotBlank(message: 'Please enter an email')]
    #[Assert\Email(message: 'Please enter a valid email')]
    public ?string $email = null;

    #[Assert\NotBlank(message: 'Please enter a password')]
    #[Assert\Length(
        min: 6,
        minMessage: 'Your password should be at least {{ limit }} characters',
        max: 4096
    )]
    public ?string $plainPassword = null;
}
