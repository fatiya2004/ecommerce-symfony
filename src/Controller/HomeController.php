<?php

namespace App\Controller;

use App\Repository\ProductRepository;
use App\Service\CatalogService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(ProductRepository $productRepository, CatalogService $catalogService): Response
    {
        $products = $productRepository->findAll();
        
        $productDTOs = [];
        foreach ($products as $product) {
            $productDTOs[] = $catalogService->mapProductToDTO($product);
        }

        return $this->render('home/index.html.twig', [
            'products' => $productDTOs,
        ]);
    }
}
