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
            $book->setPrice((string) $price);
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
            $customer->setEmail(strtolower(str_replace(' ', '.', $name)).'@mail.ru');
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

        $genresData = ['Фантастика', 'Драма', 'Триллер', 'Комедия', 'Боевик'];
        $genres = [];
        foreach ($genresData as $g) {
            $genre = new \App\Entity\Genre();
            $genre->setName($g);
            $manager->persist($genre);
            $genres[$g] = $genre;
        }

        $directorsData = [
            ['Кристофер Нолан', 'Великобритания'],
            ['Дени Вильнёв', 'Канада'],
            ['Ридли Скотт', 'Великобритания'],
        ];
        $directors = [];
        foreach ($directorsData as [$name, $country]) {
            $d = new \App\Entity\Director();
            $d->setName($name);
            $d->setCountry($country);
            $manager->persist($d);
            $directors[$name] = $d;
        }

        $sample = [
            ['Начало', 2010, 'Сны внутри снов', 8.8, 'Фантастика', 'Кристофер Нолан'],
            ['Дюна', 2021, 'Пустынная планета', 8.0, 'Фантастика', 'Дени Вильнёв'],
        ];
        foreach ($sample as [$t, $y, $desc, $r, $g, $dir]) {
            $film = new \App\Entity\Film();
            $film->setTitle($t)->setYear($y)->setDescription($desc)->setRating($r)
                 ->setGenre($genres[$g])->setDirector($directors[$dir]);
            $manager->persist($film);
        }
        $manager->flush();
    }
}
