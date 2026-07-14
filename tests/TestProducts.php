<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\ProductsController;
use App\Repository\ProductsRepository;
use App\Service\ProductsService;
use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\Query\QueryException;
use Doctrine\ORM\OptimisticLockException;
use Doctrine\ORM\ORMException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class TestProducts extends TestCase
{
    private $productsController;
    private $productsRepository;
    private $productsService;
    private $entityManager;

    protected function setUp(): void
    {
        $this->productsRepository = $this->createMock(ProductsRepository::class);
        $this->productsService = $this->createMock(ProductsService::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->productsController = new ProductsController($this->productsRepository, $this->productsService, $this->entityManager);
    }

    public function testGetProducts(): void
    {
        $products = [
            new Product(1, 'Product 1', 10.99),
            new Product(2, 'Product 2', 9.99),
        ];

        $this->productsRepository->expects($this->once())
            ->method('findAll')
            ->willReturn($products);

        $response = $this->productsController->getProducts();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($products), $response->getContent());
    }

    public function testGetProduct(): void
    {
        $product = new Product(1, 'Product 1', 10.99);

        $this->productsRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($product);

        $response = $this->productsController->getProduct(1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($product), $response->getContent());
    }

    public function testGetProductNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);

        $this->productsRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->productsController->getProduct(1);
    }

    public function testCreateProduct(): void
    {
        $product = new Product(1, 'Product 1', 10.99);

        $this->productsService->expects($this->once())
            ->method('createProduct')
            ->with($product)
            ->willReturn($product);

        $request = new Request();
        $request->request->set('name', 'Product 1');
        $request->request->set('price', 10.99);

        $response = $this->productsController->createProduct($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals(json_encode($product), $response->getContent());
    }

    public function testCreateProductInvalidRequest(): void
    {
        $this->expectException(BadRequestHttpException::class);

        $request = new Request();
        $request->request->set('name', 'Product 1');

        $this->productsController->createProduct($request);
    }

    public function testUpdateProduct(): void
    {
        $product = new Product(1, 'Product 1', 10.99);

        $this->productsRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($product);

        $this->productsService->expects($this->once())
            ->method('updateProduct')
            ->with($product)
            ->willReturn($product);

        $request = new Request();
        $request->request->set('name', 'Product 1 Updated');
        $request->request->set('price', 11.99);

        $response = $this->productsController->updateProduct(1, $request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($product), $response->getContent());
    }

    public function testUpdateProductNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);

        $this->productsRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $request = new Request();
        $request->request->set('name', 'Product 1 Updated');
        $request->request->set('price', 11.99);

        $this->productsController->updateProduct(1, $request);
    }

    public function testDeleteProduct(): void
    {
        $product = new Product(1, 'Product 1', 10.99);

        $this->productsRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($product);

        $this->entityManager->expects($this->once())
            ->method('remove')
            ->with($product);

        $this->entityManager->expects($this->once())
            ->method('flush')
            ->willReturn(null);

        $response = $this->productsController->deleteProduct(1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteProductNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);

        $this->productsRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->productsController->deleteProduct(1);
    }
}



// ProductsController.php

namespace App\Controller;

use App\Repository\ProductsRepository;
use App\Service\ProductsService;
use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class ProductsController
{
    private $productsRepository;
    private $productsService;
    private $entityManager;

    public function __construct(ProductsRepository $productsRepository, ProductsService $productsService, EntityManagerInterface $entityManager)
    {
        $this->productsRepository = $productsRepository;
        $this->productsService = $productsService;
        $this->entityManager = $entityManager;
    }

    public function getProducts(): Response
    {
        $products = $this->productsRepository->findAll();
        return new JsonResponse($products);
    }

    public function getProduct(int $id): Response
    {
        $product = $this->productsRepository->find($id);
        if (!$product) {
            throw new NotFoundHttpException('Product not found');
        }
        return new JsonResponse($product);
    }

    public function createProduct(Request $request): Response
    {
        $data = $request->request->all();
        if (!isset($data['name']) || !isset($data['price'])) {
            throw new BadRequestHttpException('Invalid request');
        }
        $product = $this->productsService->createProduct(new Product(0, $data['name'], $data['price']));
        return new JsonResponse($product, Response::HTTP_CREATED);
    }

    public function updateProduct(int $id, Request $request): Response
    {
        $product = $this->productsRepository->find($id);
        if (!$product) {
            throw new NotFoundHttpException('Product not found');
        }
        $data = $request->request->all();
        $product->setName($data['name']);
        $product->setPrice($data['price']);
        $product = $this->productsService->updateProduct($product);
        return new JsonResponse($product);
    }

    public function deleteProduct(int $id): Response
    {
        $product = $this->productsRepository->find($id);
        if (!$product) {
            throw new NotFoundHttpException('Product not found');
        }
        $this->entityManager->remove($product);
        $this->entityManager->flush();
        return new Response('', Response::HTTP_NO_CONTENT);
    }
}



// ProductsService.php

namespace App\Service;

use App\Entity\Product;

class ProductsService
{
    public function createProduct(Product $product): Product
    {
        // Create product logic
        return $product;
    }

    public function updateProduct(Product $product): Product
    {
        // Update product logic
        return $product;
    }
}



// ProductsRepository.php

namespace App\Repository;

use App\Entity\Product;
use Doctrine\ORM\EntityRepository;

class ProductsRepository extends EntityRepository
{
    public function findAll(): array
    {
        // Get all products logic
        return [];
    }

    public function find(int $id): ?Product
    {
        // Get product by id logic
        return null;
    }
}