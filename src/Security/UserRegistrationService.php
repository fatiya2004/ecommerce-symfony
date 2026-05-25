<?php

namespace App\Security;

use App\DTO\RegisterUserRequestDTO;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserRegistrationService
{
    public function __construct(
        private UserPasswordHasherInterface $userPasswordHasher,
        private EntityManagerInterface $entityManager
    ) {}

    public function registerUser(RegisterUserRequestDTO $dto): User
    {
        $user = new User();
        $user->setEmail($dto->email);
        $user->setPassword(
            $this->userPasswordHasher->hashPassword(
                $user,
                $dto->plainPassword
            )
        );

        $this->entityManager->persist($user);
        $this->entityManager->flush();
        
        return $user;
    }
}
