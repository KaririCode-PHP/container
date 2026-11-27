<?php

declare(strict_types=1);

namespace KaririCode\Container\Tests\Bindings;

use KaririCode\Container\Bindings\BindingRegistry;
use KaririCode\Container\Exceptions\BindingRegistryException;
use KaririCode\Container\Instances\InstanceStore;
use KaririCode\Container\Resolution\Decorators\DecoratorRegistry;
use KaririCode\Container\Resolution\Resolvers\DependencyInjectionResolver;
use KaririCode\Container\Tests\Example\Services\Contracts\DatabaseService as DatabaseServiceContract;
use KaririCode\Container\Tests\Example\Services\Contracts\LoggerService as LoggerServiceContract;
use KaririCode\Container\Tests\Example\Services\Database\DatabaseService;
use KaririCode\Container\Tests\Example\Services\Logging\LoggerService;
use KaririCode\Container\Tests\Example\Services\User\UserService;
use PHPUnit\Framework\TestCase;

final class BindingRegistryTest extends TestCase
{
    private BindingRegistry $bindingRegistry;
    private DependencyInjectionResolver $resolver;

    protected function setUp(): void
    {
        $this->bindingRegistry = new BindingRegistry();
        $instanceStore = new InstanceStore();
        $decoratorRegistry = new DecoratorRegistry();
        $this->resolver = new DependencyInjectionResolver($instanceStore, $this->bindingRegistry, $decoratorRegistry);
    }

    public function testCanBindAbstractToConcreteImplementation(): void
    {
        $this->bindingRegistry->bind(LoggerServiceContract::class, LoggerService::class);
        $this->bindingRegistry->bind(DatabaseServiceContract::class, DatabaseService::class);

        $logger = $this->resolver->make(LoggerServiceContract::class);
        $database = $this->resolver->make(DatabaseServiceContract::class);

        $this->assertInstanceOf(LoggerService::class, $logger);
        $this->assertInstanceOf(DatabaseService::class, $database);
    }

    public function testCanBindWithConstructorParameters(): void
    {
        $this->bindingRegistry->bind(LoggerServiceContract::class, LoggerService::class);
        $this->bindingRegistry->bind(DatabaseServiceContract::class, DatabaseService::class);
        $this->bindingRegistry->bind(UserService::class, UserService::class, [
            LoggerServiceContract::class,
            DatabaseServiceContract::class,
        ]);

        $userService = $this->resolver->make(UserService::class);

        $this->assertInstanceOf(UserService::class, $userService);
    }

    public function testThrowsExceptionWhenBindingInvalidAbstract(): void
    {
        $this->expectException(BindingRegistryException::class);
        $this->expectExceptionMessage("Invalid abstract name: ''.");

        $this->bindingRegistry->bind('');
    }

    public function testThrowsExceptionWhenBindingNonInstantiableTarget(): void
    {
        $this->expectException(BindingRegistryException::class);
        $this->expectExceptionMessage("Cannot resolve or instantiate class/interface: NonInvokable");

        $this->bindingRegistry->bind(LoggerServiceContract::class, "NonInvokable");
    }

    public function testCanRegisterSingleton(): void
    {
        $this->bindingRegistry->singleton(LoggerServiceContract::class, LoggerService::class);

        $logger1 = $this->resolver->make(LoggerServiceContract::class);
        $logger2 = $this->resolver->make(LoggerServiceContract::class);

        $this->assertSame($logger1, $logger2);
    }

    public function testCanGetBinding(): void
    {
        $this->bindingRegistry->bind(LoggerServiceContract::class, LoggerService::class);

        $binding = $this->bindingRegistry->getBinding(LoggerServiceContract::class);

        $this->assertIsArray($binding);
        $this->assertArrayHasKey('concrete', $binding);
        $this->assertEquals(LoggerService::class, $binding['concrete']);
    }

    public function testGetBindingReturnsNullForNonExistentBinding(): void
    {
        $binding = $this->bindingRegistry->getBinding('NonExistentBinding');

        $this->assertNull($binding);
    }

    public function testThrowsExceptionWhenGettingBindingWithInvalidAbstract(): void
    {
        $this->expectException(BindingRegistryException::class);
        $this->expectExceptionMessage("Invalid abstract name: ''.");

        $this->bindingRegistry->getBinding('');
    }

    public function testCanGetBindings(): void
    {
        $this->bindingRegistry->bind(LoggerServiceContract::class, LoggerService::class);
        $this->bindingRegistry->bind(DatabaseServiceContract::class, DatabaseService::class);

        $bindings = $this->bindingRegistry->getBindings();

        $this->assertArrayHasKey(LoggerServiceContract::class, $bindings);
        $this->assertArrayHasKey(DatabaseServiceContract::class, $bindings);
    }

    public function testThrowsExceptionWhenGettingSingletonWithInvalidAbstract(): void
    {
        $this->expectException(BindingRegistryException::class);
        $this->expectExceptionMessage("Invalid abstract name: ''.");

        $this->bindingRegistry->getSingleton('');
    }

    public function testCanGetSingletons(): void
    {
        $this->bindingRegistry->singleton(LoggerServiceContract::class, LoggerService::class);
        $this->bindingRegistry->singleton(DatabaseServiceContract::class, DatabaseService::class);

        $singletons = $this->bindingRegistry->getSingletons();

        $this->assertArrayHasKey(LoggerServiceContract::class, $singletons);
        $this->assertArrayHasKey(DatabaseServiceContract::class, $singletons);
    }

    public function testThrowsExceptionWhenCallableHasNonInstantiableParameterType(): void
    {
        $this->expectException(BindingRegistryException::class);

        $callable = function (NonInstantiableClass $param) {
        };

        // Tentamos fazer o bind com a função anônima
        $this->bindingRegistry->bind('example', $callable);
    }

    public function testSingletonThrowsExceptionForInvalidAbstract(): void
    {
        $this->expectException(BindingRegistryException::class);
        $this->expectExceptionMessage("Invalid abstract name: ''.");

        // Attempt to register a singleton with an empty abstract
        $this->bindingRegistry->singleton('');
    }

    private function resetBindings(): void
    {
        $this->bindingRegistry = new BindingRegistry();
    }

    protected function tearDown(): void
    {
        $this->resetBindings();
    }
}
