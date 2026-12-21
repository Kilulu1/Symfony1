<?php

namespace App\DataFixtures;

use App\Entity\Product;
use App\Entity\Warehouse;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class WarehouseFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $warehouse1 = new Warehouse();
        $warehouse1->setName('Центральный склад');
        $warehouse1->setAddress('Москва, ул. Складская, 1');
        $manager->persist($warehouse1);

        $warehouse2 = new Warehouse();
        $warehouse2->setName('Северный склад');
        $warehouse2->setAddress('Санкт-Петербург, ул. Логистическая, 15');
        $manager->persist($warehouse2);
        $products = [
            ['Ноутбук', 'Мощный игровой ноутбук', 150000, 2.5, $warehouse1],
            ['Мышь', 'Беспроводная мышь', 2500, 0.15, $warehouse1],
            ['Клавиатура', 'Механическая клавиатура', 8000, 0.9, $warehouse2],
            ['Монитор', '27 дюймов, 4K', 45000, 5.2, $warehouse2],
        ];

        foreach ($products as [$name, $desc, $price, $weight, $warehouse]) {
            $product = new Product();
            $product->setName($name);
            $product->setDescription($desc);
            $product->setPrice((string) $price);
            $product->setWeight($weight);
            $product->setWarehouse($warehouse);
            $manager->persist($product);
        }

        $manager->flush();
    }
}
