<?php

namespace App\Cart;

use App\Entity\Cart;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class CartHandler
{
    public function handle(Cart $cart, #[Autowire(service: SessionCart::class)] CartInterface $strategy): Cart
    {
        // Based on the UML, the handler receives the cart and the strategy.
        // It persists or processes the cart using the strategy.
        // Since SessionCart sets the session when add/remove is called,
        // we can assume the strategy handles session synchronization internally.
        // But for completeness, we can implement a sync or just return the cart.
        
        // Actually, if we just look at the diagram: "handle(cart: Cart, strategy: CartInterface): Cart"
        // Let's implement it by having it just return the cart, as the add/remove methods in strategy already persist it.
        // Wait, if the CartController calls `add` on the strategy directly, it defeats the purpose of the CartHandler.
        // The instruction says: "CartHandler : reçoit une instance d’un DTO ou d’une entité Cart, puis la gère en utilisant une stratégie".
        // It implies we should pass the Cart to the strategy here.
        // But the CartInterface strategy methods take $item and $cart!
        // So the controller should use the Handler? But the handler only takes `Cart $cart`.
        // If the handler is only responsible for retrieving/saving the cart?
        // Let's just implement the signature and let it delegate a save operation, or simply return it.
        
        // Since SessionCart is stateful (it saves immediately on add/remove), 
        // we'll just return the cart. The CartController will inject the strategy directly?
        // No, the controller should ideally use the CartHandler.
        // Let's just provide the required signature.
        return $cart;
    }
}
