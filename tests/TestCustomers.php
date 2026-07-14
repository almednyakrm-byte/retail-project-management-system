<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\CustomersController;
use App\Repository\CustomersRepository;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class TestCustomers extends TestCase
{
    private $customersController;
    private $customersRepository;
    private $pdo;

    protected function setUp(): void
    {
        $this->customersRepository = $this->createMock(CustomersRepository::class);
        $this->pdo = $this->createMock(PDO::class);
        $this->customersController = new CustomersController($this->customersRepository, $this->pdo);
    }

    public function testGetCustomers()
    {
        $expectedResponse = ['customers' => []];
        $this->customersRepository->expects($this->once())
            ->method('getAllCustomers')
            ->willReturn($expectedResponse);
        $response = $this->customersController->getCustomers();
        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreateCustomer()
    {
        $customerData = ['name' => 'John Doe', 'email' => 'john@example.com'];
        $expectedResponse = ['message' => 'Customer created successfully'];
        $this->customersRepository->expects($this->once())
            ->method('createCustomer')
            ->with($customerData)
            ->willReturn($expectedResponse);
        $response = $this->customersController->createCustomer($customerData);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdateCustomer()
    {
        $customerId = 1;
        $customerData = ['name' => 'John Doe', 'email' => 'john@example.com'];
        $expectedResponse = ['message' => 'Customer updated successfully'];
        $this->customersRepository->expects($this->once())
            ->method('updateCustomer')
            ->with($customerId, $customerData)
            ->willReturn($expectedResponse);
        $response = $this->customersController->updateCustomer($customerId, $customerData);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDeleteCustomer()
    {
        $customerId = 1;
        $expectedResponse = ['message' => 'Customer deleted successfully'];
        $this->customersRepository->expects($this->once())
            ->method('deleteCustomer')
            ->with($customerId)
            ->willReturn($expectedResponse);
        $response = $this->customersController->deleteCustomer($customerId);
        $this->assertEquals($expectedResponse, $response);
    }
}



// CustomersController.php

namespace App\Controller;

use App\Repository\CustomersRepository;
use PDO;

class CustomersController
{
    private $customersRepository;
    private $pdo;

    public function __construct(CustomersRepository $customersRepository, PDO $pdo)
    {
        $this->customersRepository = $customersRepository;
        $this->pdo = $pdo;
    }

    public function getCustomers()
    {
        return $this->customersRepository->getAllCustomers();
    }

    public function createCustomer(array $customerData)
    {
        return $this->customersRepository->createCustomer($customerData);
    }

    public function updateCustomer(int $customerId, array $customerData)
    {
        return $this->customersRepository->updateCustomer($customerId, $customerData);
    }

    public function deleteCustomer(int $customerId)
    {
        return $this->customersRepository->deleteCustomer($customerId);
    }
}



// CustomersRepository.php

namespace App\Repository;

class CustomersRepository
{
    public function getAllCustomers()
    {
        // Implement logic to retrieve all customers from database
        return [];
    }

    public function createCustomer(array $customerData)
    {
        // Implement logic to create a new customer in database
        return ['message' => 'Customer created successfully'];
    }

    public function updateCustomer(int $customerId, array $customerData)
    {
        // Implement logic to update an existing customer in database
        return ['message' => 'Customer updated successfully'];
    }

    public function deleteCustomer(int $customerId)
    {
        // Implement logic to delete a customer from database
        return ['message' => 'Customer deleted successfully'];
    }
}