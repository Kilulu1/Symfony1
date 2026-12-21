<?php

namespace App\Controller;

use App\Entity\Book;
use App\Entity\Customer;
use App\Entity\Order;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class BookstoreController extends AbstractController
{
    #[Route('/bookstore', name: 'bookstore_index')]
    public function index(EntityManagerInterface $em): Response
    {

        $customersWithOrders = $em->createQueryBuilder()
            ->select('c.name, c.email, COUNT(o.id) as orders_count')
            ->from(Customer::class, 'c')
            ->leftJoin('c.orders', 'o')
            ->groupBy('c.id')
            ->orderBy('orders_count', 'DESC')
            ->getQuery()
            ->getResult();

        $orders = $em->getRepository(Order::class)->findAll();
        $ordersFull = [];
        foreach ($orders as $order) {
            $ordersFull[] = [
                'id' => $order->getId(),
                'customer' => $order->getCustomer()->getName(),
                'date' => $order->getCreatedAt(),
                'total' => $order->getTotal(),
            ];
        }

        $topCustomers = $em->createQueryBuilder()
            ->select('c.name, SUM(oi.quantity * b.price) as total_spent')
            ->from(Customer::class, 'c')
            ->join('c.orders', 'o')
            ->join('o.items', 'oi')
            ->join('oi.book', 'b')
            ->groupBy('c.id')
            ->orderBy('total_spent', 'DESC')
            ->setMaxResults(3)
            ->getQuery()
            ->getResult();

        $avgCheck = 0.0;
        if (count($ordersFull) > 0) {
            $totalSum = 0.0;
            foreach ($ordersFull as $row) {
                $totalSum += $row['total'];
            }
            $avgCheck = $totalSum / count($ordersFull);
        }

        $mostExpensiveBook = $em->createQueryBuilder()
            ->select('b.title, b.price')
            ->from(Book::class, 'b')
            ->orderBy('b.price', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getSingleResult();

        return $this->render('bookstore/index.html.twig', [
            'customers_with_orders' => $customersWithOrders,
            'orders_with_total' => $ordersFull,
            'top_customers' => $topCustomers,
            'avg_check' => $avgCheck,
            'most_expensive_book' => $mostExpensiveBook,
        ]);
    }
}