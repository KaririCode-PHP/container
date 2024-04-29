<?php

declare(strict_types=1);

namespace KaririCode\Container\Tests\Helpers;

use KaririCode\Container\Helpers\MethodValidatorTrait;
use KaririCode\Container\Tests\Example\Services\Database\DatabaseService;
use KaririCode\Container\Tests\Example\Services\Logging\LoggerService;
use KaririCode\Container\Tests\Example\Services\User\UserService;
use PHPUnit\Framework\TestCase;

final class MethodValidatorTraitTest extends TestCase
{
    use MethodValidatorTrait;

    private UserService $userService;

    protected function setUp(): void
    {
        parent::setUp();

        // Instanciar UserService com suas dependências
        $this->userService = new UserService(
            new LoggerService(),
            new DatabaseService()
        );
    }

    public function testIsMethodCallable(): void
    {
        $callable = [$this->userService, 'createUser'];
        $this->assertTrue($this->isMethodCallable($callable));

        $callableFunction = function (): string { return "Hello"; };
        $this->assertTrue($this->isMethodCallable($callableFunction));
    }

    public function testHasValidCallableStructure(): void
    {
        $callableArray = [$this->userService, 'createUser'];
        $this->assertTrue($this->hasValidCallableStructure($callableArray));

        $callableFunction = function (): string { return "Hello"; };
        $this->assertFalse($this->hasValidCallableStructure($callableFunction));
    }

    public function testIsTargetValidObjectOrClass(): void
    {
        $this->assertTrue($this->isTargetValidObjectOrClass($this->userService));
        $this->assertTrue($this->isTargetValidObjectOrClass(UserService::class));
    }

    public function testDoesMethodExist(): void
    {
        $this->assertTrue($this->doesMethodExist(UserService::class, 'createUser'));
        $this->assertFalse($this->doesMethodExist(DatabaseService::class, 'nonExistentMethod'));
    }
}
