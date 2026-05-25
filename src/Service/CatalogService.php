<?php

namespace App\Service;

use App\DTO\CategoryResponseDTO;
use App\DTO\ProductResponseDTO;
use App\Entity\Category;
use App\Entity\Product;

class CatalogService
{
    public function mapProductToDTO(Product $product): ProductResponseDTO
    {
        return new ProductResponseDTO(
            id: $product->getId(),
            title: $product->getTitle(),
            description: $product->getDescription(),
            sellPrice: $product->getSellPrice(),
            image: $product->getImage(),
            categoryName: $product->getCategory()?->getName()
        );
    }

    public function mapCategoryToDTO(Category $category, bool $includeProducts = false): CategoryResponseDTO
    {
        $productsDto = [];
        if ($includeProducts) {
            foreach ($category->getProducts() as $product) {
                $productsDto[] = $this->mapProductToDTO($product);
            }
        }

        return new CategoryResponseDTO(
            id: $category->getId(),
            name: $category->getName(),
            slug: $category->getSlug(),
            description: $category->getDescription(),
            products: $productsDto
        );
    }

    public function mapCartToDTO(\App\Entity\Cart $cart): \App\DTO\CartResponseDTO
    {
        $itemsDto = [];
        foreach ($cart->getCartItems() as $item) {
            $product = $item->getProduct();
            $itemsDto[] = new \App\DTO\CartItemResponseDTO(
                productId: $product->getId(),
                title: $product->getTitle(),
                price: $item->getPrice(),
                quantity: $item->getQuantity(),
                subTotal: $item->getPrice() * $item->getQuantity(),
                image: $product->getImage(),
                categoryName: $product->getCategory()?->getName()
            );
        }

        return new \App\DTO\CartResponseDTO(
            items: $itemsDto,
            total: $cart->total()
        );
    }
}
