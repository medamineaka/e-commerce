<?php
namespace App\DataFixtures;
use App\Entity\Category;
use App\Entity\Product;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $category1 = new Category();
        $category1->setName('Électronique');
        $manager->persist($category1);

        $category2 = new Category();
        $category2->setName('Vêtements');
        $manager->persist($category2);

        for ($i = 1; $i <= 5; $i++) {
            $product = new Product();
            $product->setName('Produit ' . $i);
            $product->setPrice(rand(10, 500));
            $product->setDescription('Description du produit ' . $i);
            $product->setCategory($category1);
            $manager->persist($product);
        }

        for ($i = 6; $i <= 10; $i++) {
            $product = new Product();
            $product->setName('Produit ' . $i);
            $product->setPrice(rand(10, 200));
            $product->setDescription('Description du produit ' . $i);
            $product->setCategory($category2);
            $manager->persist($product);
        }

        $manager->flush();
    }
}
