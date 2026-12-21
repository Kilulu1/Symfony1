<?php

namespace App\Controller;

use App\Entity\Product;
use App\Entity\Warehouse;
use App\Form\ProductType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/warehouse')]
class WarehouseController extends AbstractController
{
    private EntityManagerInterface $em;

    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    #[Route('/products', name: 'warehouse_products', methods: ['GET'])]
    public function products(): Response
    {
        $products = $this->em->getRepository(Product::class)->findAll();

        return $this->render('warehouse/products.html.twig', [
            'products' => $products,
        ]);
    }

    #[Route('/', name: 'warehouse_index', methods: ['GET'])]
    public function index(): Response
    {
        $warehouses = $this->em->getRepository(Warehouse::class)->findAll();

        $warehousesWithCount = [];
        foreach ($warehouses as $warehouse) {
            $count = $this->em->createQueryBuilder()
                ->select('COUNT(p.id)')
                ->from(Product::class, 'p')
                ->where('p.warehouse = :warehouse')
                ->setParameter('warehouse', $warehouse)
                ->getQuery()
                ->getSingleScalarResult();

            $warehousesWithCount[] = [
                'warehouse' => $warehouse,
                'products_count' => $count,
            ];
        }

        return $this->render('warehouse/index.html.twig', [
            'warehouses' => $warehousesWithCount,
        ]);
    }

    #[Route('/product/new', name: 'warehouse_product_new', methods: ['GET', 'POST'])]
    public function newProduct(Request $request): Response
    {
        $product = new Product();
        $form = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->em->persist($product);
            $this->em->flush();

            $this->addFlash('success', 'Товар «' . $product->getName() . '» добавлен на склад «' . $product->getWarehouse()->getName() . '»');
            return $this->redirectToRoute('warehouse_products');
        }

        return $this->render('warehouse/new_product.html.twig', [
            'form' => $form,
        ]);
    }
}