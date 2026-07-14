<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\InventoryController;
use App\Repository\InventoryRepository;
use App\Entity\Inventory;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class TestInventory extends TestCase
{
    private $inventoryController;
    private $inventoryRepository;
    private $pdoMock;

    protected function setUp(): void
    {
        $this->pdoMock = $this->createMock('PDO');
        $this->inventoryRepository = $this->createMock(InventoryRepository::class);
        $this->inventoryController = new InventoryController($this->inventoryRepository);
    }

    public function testGetInventory(): void
    {
        $inventory = new Inventory();
        $inventory->setId(1);
        $inventory->setName('Test Inventory');
        $inventory->setDescription('Test Description');

        $this->inventoryRepository->expects($this->once())
            ->method('findAll')
            ->willReturn([$inventory]);

        $response = $this->inventoryController->getInventory();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'Test Inventory', 'description' => 'Test Description'], $response->getContent());
    }

    public function testGetInventoryById(): void
    {
        $inventory = new Inventory();
        $inventory->setId(1);
        $inventory->setName('Test Inventory');
        $inventory->setDescription('Test Description');

        $this->inventoryRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($inventory);

        $response = $this->inventoryController->getInventory(1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'Test Inventory', 'description' => 'Test Description'], $response->getContent());
    }

    public function testGetInventoryByIdNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);

        $this->inventoryRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->inventoryController->getInventory(1);
    }

    public function testPostInventory(): void
    {
        $inventory = new Inventory();
        $inventory->setName('Test Inventory');
        $inventory->setDescription('Test Description');

        $this->inventoryRepository->expects($this->once())
            ->method('save')
            ->with($inventory);

        $request = new Request();
        $request->request->set('name', 'Test Inventory');
        $request->request->set('description', 'Test Description');

        $response = $this->inventoryController->postInventory($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'Test Inventory', 'description' => 'Test Description'], $response->getContent());
    }

    public function testPutInventory(): void
    {
        $inventory = new Inventory();
        $inventory->setId(1);
        $inventory->setName('Test Inventory');
        $inventory->setDescription('Test Description');

        $this->inventoryRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($inventory);

        $this->inventoryRepository->expects($this->once())
            ->method('save')
            ->with($inventory);

        $request = new Request();
        $request->request->set('name', 'Updated Test Inventory');
        $request->request->set('description', 'Updated Test Description');

        $response = $this->inventoryController->putInventory(1, $request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'Updated Test Inventory', 'description' => 'Updated Test Description'], $response->getContent());
    }

    public function testPutInventoryNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);

        $this->inventoryRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $request = new Request();
        $request->request->set('name', 'Updated Test Inventory');
        $request->request->set('description', 'Updated Test Description');

        $this->inventoryController->putInventory(1, $request);
    }

    public function testDeleteInventory(): void
    {
        $inventory = new Inventory();
        $inventory->setId(1);
        $inventory->setName('Test Inventory');
        $inventory->setDescription('Test Description');

        $this->inventoryRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($inventory);

        $this->inventoryRepository->expects($this->once())
            ->method('remove')
            ->with($inventory);

        $response = $this->inventoryController->deleteInventory(1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteInventoryNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);

        $this->inventoryRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->inventoryController->deleteInventory(1);
    }
}



// InventoryController.php

namespace App\Controller;

use App\Repository\InventoryRepository;
use App\Entity\Inventory;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class InventoryController
{
    private $inventoryRepository;

    public function __construct(InventoryRepository $inventoryRepository)
    {
        $this->inventoryRepository = $inventoryRepository;
    }

    public function getInventory(Request $request)
    {
        $inventory = $this->inventoryRepository->findAll();
        return new Response(json_encode($inventory));
    }

    public function getInventory($id, Request $request)
    {
        $inventory = $this->inventoryRepository->find($id);
        if (!$inventory) {
            throw new NotFoundHttpException('Inventory not found');
        }
        return new Response(json_encode($inventory));
    }

    public function postInventory(Request $request)
    {
        $inventory = new Inventory();
        $inventory->setName($request->request->get('name'));
        $inventory->setDescription($request->request->get('description'));
        $this->inventoryRepository->save($inventory);
        return new Response(json_encode($inventory), Response::HTTP_CREATED);
    }

    public function putInventory($id, Request $request)
    {
        $inventory = $this->inventoryRepository->find($id);
        if (!$inventory) {
            throw new NotFoundHttpException('Inventory not found');
        }
        $inventory->setName($request->request->get('name'));
        $inventory->setDescription($request->request->get('description'));
        $this->inventoryRepository->save($inventory);
        return new Response(json_encode($inventory));
    }

    public function deleteInventory($id, Request $request)
    {
        $inventory = $this->inventoryRepository->find($id);
        if (!$inventory) {
            throw new NotFoundHttpException('Inventory not found');
        }
        $this->inventoryRepository->remove($inventory);
        return new Response('', Response::HTTP_NO_CONTENT);
    }
}