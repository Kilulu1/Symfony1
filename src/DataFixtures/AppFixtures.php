<?php

namespace App\DataFixtures;

use App\Entity\Book;
use App\Entity\Customer;
use App\Entity\Order;
use App\Entity\OrderItem;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $booksData = [
            ['Война и мир', 1200],
            ['Преступление и наказание', 650],
            ['Мастер и Маргарита', 800],
            ['1984', 450],
            ['Гарри Поттер и философский камень', 900],
            ['Золотой телёнок', 550],
            ['Анна Каренина', 750],
            ['Идиот', 700],
        ];

        $books = [];
        foreach ($booksData as [$title, $price]) {
            $book = new Book();
            $book->setTitle($title);
            $book->setPrice((string)$price);
            $manager->persist($book);
            $books[] = $book;
        }

        $customersData = [
            'Иван Петров',
            'Мария Сидорова',
            'Алексей Смирнов',
            'Елена Козлова',
            'Дмитрий Волков',
        ];

        $customers = [];
        foreach ($customersData as $name) {
            $customer = new Customer();
            $customer->setName($name);
            $customer->setEmail(strtolower(str_replace(' ', '.', $name)) . '@mail.ru');
            $manager->persist($customer);
            $customers[] = $customer;
        }

        $ordersData = [
            0 => [[0 => 2, 2 => 1], [4 => 1, 5 => 3]],
            1 => [[1 => 1, 3 => 2], [6 => 1], [0 => 1, 7 => 1]],
            2 => [[2 => 2, 4 => 1]],
            3 => [[0 => 1, 1 => 1, 2 => 1, 3 => 1, 4 => 1, 5 => 1, 6 => 1, 7 => 1]],
            4 => [[7 => 2, 6 => 1]],
        ];

        foreach ($ordersData as $custIdx => $orders) {
            foreach ($orders as $bookQty) {
                $order = new Order();
                $order->setCustomer($customers[$custIdx]);
                foreach ($bookQty as $bookIdx => $qty) {
                    $item = new OrderItem();
                    $item->setBook($books[$bookIdx]);
                    $item->setQuantity($qty);
                    $order->addItem($item);
                }
                $manager->persist($order);
            }
        }

        $manager->flush();
    }
}