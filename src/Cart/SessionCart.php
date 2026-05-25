<?php

namespace App\Cart;

use App\Entity\Cart;
use App\Entity\CartItem;
use Symfony\Component\HttpFoundation\RequestStack;

class SessionCart implements CartInterface
{
    public function __construct(private RequestStack $requestStack) {}

    public function add(CartItem $item, Cart $cart): Cart
    {
        $existingItem = null;
        foreach ($cart->getCartItems() as $cartItem) {
            if ($cartItem->getProduct()->getId() === $item->getProduct()->getId()) {
                $existingItem = $cartItem;
                break;
            }
        }

        if ($existingItem) {
            $existingItem->setQuantity($existingItem->getQuantity() + $item->getQuantity());
        } else {
            $cart->addCartItem($item);
        }

        $this->requestStack->getSession()->set($cart->getId(), $cart);

        return $cart;
    }

    public function remove(CartItem $item, Cart $cart): Cart
    {
        foreach ($cart->getCartItems() as $cartItem) {
            if ($cartItem->getProduct()->getId() === $item->getProduct()->getId()) {
                $cart->removeCartItem($cartItem);
                break;
            }
        }

        $this->requestStack->getSession()->set($cart->getId(), $cart);

        return $cart;
    }

    public function getCart(string $identifier): Cart
    {
        $session = $this->requestStack->getSession();
        
        if (!$session->has($identifier)) {
            $cart = new Cart($identifier);
            $session->set($identifier, $cart);
        }

        return $session->get($identifier);
    }

    public function clearCart(string $identifier): void
    {
        $this->requestStack->getSession()->remove($identifier);
    }
}
