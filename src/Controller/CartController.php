<?php

namespace App\Controller;

use App\Cart\CartHandler;
use App\Cart\CartInterface;
use App\Cart\SessionCart;
use App\DTO\AddToCartRequestDTO;
use App\Entity\CartItem;
use App\Repository\ProductRepository;
use App\Service\CatalogService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CartController extends AbstractController
{
    private const CART_SESSION_ID = 'shopping_cart';

    #[Route('/cart', name: 'app_cart')]
    public function index(#[Autowire(service: SessionCart::class)] CartInterface $strategy, CatalogService $catalogService): Response
    {
        $cart = $strategy->getCart(self::CART_SESSION_ID);
        $cartDTO = $catalogService->mapCartToDTO($cart);

        return $this->render('cart/index.html.twig', [
            'cart' => $cartDTO,
        ]);
    }

    #[Route('/cart/add/{id}', name: 'app_cart_add', methods: ['POST'])]
    public function add(int $id, Request $request, CartHandler $cartHandler, #[Autowire(service: SessionCart::class)] CartInterface $strategy, ProductRepository $productRepository): Response
    {
        $dto = new AddToCartRequestDTO(
            productId: $id,
            quantity: (int) $request->request->get('quantity', 1)
        );

        $product = $productRepository->find($dto->productId);
        if (!$product) {
            throw $this->createNotFoundException('Product not found');
        }
        
        $cartItem = new CartItem();
        $cartItem->setProduct($product);
        $cartItem->setPrice($product->getSellPrice());
        $cartItem->setQuantity($dto->quantity);

        $cart = $strategy->getCart(self::CART_SESSION_ID);
        $cart = $strategy->add($cartItem, $cart);
        
        $cartHandler->handle($cart, $strategy);

        return $this->redirectToRoute('app_cart');
    }

    #[Route('/cart/remove/{id}', name: 'app_cart_remove')]
    public function remove(int $id, CartHandler $cartHandler, #[Autowire(service: SessionCart::class)] CartInterface $strategy, ProductRepository $productRepository): Response
    {
        $product = $productRepository->find($id);
        if ($product) {
            $cartItem = new CartItem();
            $cartItem->setProduct($product);
            
            $cart = $strategy->getCart(self::CART_SESSION_ID);
            $cart = $strategy->remove($cartItem, $cart);
            
            $cartHandler->handle($cart, $strategy);
        }
        
        return $this->redirectToRoute('app_cart');
    }
}
