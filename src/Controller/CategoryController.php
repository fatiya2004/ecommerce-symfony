<?php

namespace App\Controller;

use App\Entity\Category;
use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;
use App\Service\CatalogService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CategoryController extends AbstractController
{
    #[Route('/category', name: 'app_category')]
    public function index(CategoryRepository $categoryRepository, CatalogService $catalogService): Response
    {
        $categories = $categoryRepository->findAll();
        
        $categoryDTOs = [];
        foreach ($categories as $category) {
            $categoryDTOs[] = $catalogService->mapCategoryToDTO($category, true); // true to get product count
        }

        return $this->render('category/index.html.twig', [
            'categories' => $categoryDTOs,
        ]);
    }

    #[Route('/category/{slug}', name: 'app_category_show')]
    public function show(string $slug, CategoryRepository $categoryRepository, ProductRepository $productRepository, CatalogService $catalogService): Response
    {
        $category = $categoryRepository->findOneBy(['slug' => $slug]);
        
        if (!$category) {
            throw $this->createNotFoundException('Category not found');
        }

        $products = $productRepository->findBy(['category' => $category]);
        
        $productDTOs = [];
        foreach ($products as $product) {
            $productDTOs[] = $catalogService->mapProductToDTO($product);
        }

        return $this->render('category/products.html.twig', [
            'category' => $catalogService->mapCategoryToDTO($category, false),
            'products' => $productDTOs,
        ]);
    }
}
