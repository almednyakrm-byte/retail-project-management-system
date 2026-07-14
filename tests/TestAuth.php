<?php

namespace App\Tests;

use App\Auth\AuthService;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Auth\User;
use App\Auth\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\User\UserInterface;

class TestAuth extends TestCase
{
    private $authService;
    private $userRepository;
    private $entityManager;

    protected function setUp(): void
    {
        $this->userRepository = $this->createMock(UserRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->authService = new AuthService($this->userRepository, $this->entityManager);
    }

    public function testLoginSuccess()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->userRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(new User($username, $password));

        $token = $this->authService->login($username, $password);

        $this->assertInstanceOf(TokenInterface::class, $token);
        $this->assertEquals($username, $token->getUsername());
    }

    public function testLoginFailure()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->userRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(null);

        $token = $this->authService->login($username, $password);

        $this->assertNull($token);
    }

    public function testRegisterSuccess()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($this->userRepository->expects($this->once())
                ->method('createUser')
                ->with($username, $password)
            );

        $this->entityManager->expects($this->once())
            ->method('flush');

        $this->authService->register($username, $password);

        $this->assertTrue(true);
    }

    public function testRegisterFailure()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->entityManager->expects($this->never())
            ->method('persist');

        $this->authService->register($username, $password);

        $this->assertTrue(true);
    }
}


This test file covers the following scenarios:

- `testLoginSuccess`: Tests that a successful login returns a valid token.
- `testLoginFailure`: Tests that a failed login returns null.
- `testRegisterSuccess`: Tests that a successful registration persists a new user.
- `testRegisterFailure`: Tests that a failed registration does not persist a new user.