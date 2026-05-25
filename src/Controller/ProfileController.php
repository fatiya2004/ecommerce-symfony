<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

use App\DTO\UserResponseDTO;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ProfileController extends AbstractController
{
    #[Route('/profile', name: 'app_profile')]
    #[IsGranted('ROLE_USER')]
    public function index(): Response
    {
        /** @var \App\Entity\User $user */
        $user = $this->getUser();
        
        $userDTO = new UserResponseDTO(
            id: $user->getId(),
            email: $user->getEmail(),
            roles: $user->getRoles()
        );

        return $this->render('profile/index.html.twig', [
            'userDTO' => $userDTO,
        ]);
    }
}
