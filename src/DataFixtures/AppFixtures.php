<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Product;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $hasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        // 1. Create a Test User
        $user = new User();
        $user->setEmail('test@example.com');
        $user->setPassword($this->hasher->hashPassword($user, 'password123'));
        $manager->persist($user);

        // 2. Create Categories
        $catElectronics = new Category();
        $catElectronics->setName('Electronics');
        $catElectronics->setDescription('Gadgets, devices, and accessories.');
        $catElectronics->setSlug('electronics');
        $manager->persist($catElectronics);

        $catClothing = new Category();
        $catClothing->setName('Clothing');
        $catClothing->setDescription('Apparel and fashion items.');
        $catClothing->setSlug('clothing');
        $manager->persist($catClothing);

        // 3. Create Products
        // Electronics
        $product1 = new Product();
        $product1->setTitle('Wireless Headphones');
        $product1->setDescription('High quality wireless headphones with noise cancellation.');
        $product1->setSellPrice(129.99);
        $product1->setCategory($catElectronics);
        $manager->persist($product1);

        $product2 = new Product();
        $product2->setTitle('Bluetooth Speaker');
        $product2->setDescription('Portable bluetooth speaker with deep bass.');
        $product2->setSellPrice(59.99);
        $product2->setCategory($catElectronics);
        $manager->persist($product2);

        // Clothing
        $product3 = new Product();
        $product3->setTitle('Classic Leather Jacket');
        $product3->setDescription('Genuine leather jacket for a timeless look.');
        $product3->setSellPrice(199.50);
        $product3->setCategory($catClothing);
        $manager->persist($product3);

        $product4 = new Product();
        $product4->setTitle('Cotton T-Shirt');
        $product4->setDescription('Comfortable 100% cotton t-shirt.');
        $product4->setSellPrice(19.99);
        $product4->setCategory($catClothing);
        $manager->persist($product4);

        $manager->flush();
    }
}
