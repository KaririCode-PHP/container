<?php

use KaririCode\Container\Bindings\BindingRegistry;
use PHPUnit\Framework\TestCase;
use KaririCode\Container\Container;
use KaririCode\Container\ContainerBuilder;
use KaririCode\Container\Exceptions\InstanceStoreException;
use KaririCode\Container\Instances\InstanceStore;
use KaririCode\Container\Resolution\Decorators\DecoratorRegistry;
use KaririCode\Container\Resolution\Resolvers\DependencyInjectionResolver;
use KaririCode\Container\Tests\Example\Decorators\CustomDecorator;
use KaririCode\Container\Tests\Example\Services\Contracts\LoggerService as LoggerServiceContract;
use KaririCode\Container\Tests\Example\Services\User\UserService;
use KaririCode\Container\Tests\Example\Services\Database\DatabaseService;
use KaririCode\Container\Tests\Example\Services\Logging\LoggerService;

final class ContainerTest extends TestCase
{
    private Container $container;

    protected function setUp(): void
    {
        $this->container = ContainerBuilder::create();
    }

    public function testContainerCreation(): void
    {
        $this->assertInstanceOf(Container::class, $this->container);
    }

    public function testSingleton(): void
    {
        $loggerServiceContract = LoggerServiceContract::class;
        $this->expectException(InstanceStoreException::class);
        $this->expectExceptionMessage("Instance [$loggerServiceContract] already exists.");

        $this->container->singleton($loggerServiceContract, LoggerService::class);

        $this->container->make($loggerServiceContract);
        $this->container->make($loggerServiceContract);
    }


    public function testMakeWithParameters(): void
    {
        $this->container->bind(DatabaseService::class, function ($query) {
            $database = new DatabaseService();
            return $database->query($query);
        });

        $this->expectOutputString('SELECT * FROM tb_xpto');
        $resolved = $this->container->make(DatabaseService::class, ['query' => 'SELECT * FROM tb_xpto']);

        $this->assertInstanceOf(DatabaseService::class, $resolved);
    }


    // public function testCall(): void
    // {
    //     $result = $this->container->call(function (LoggerService $logger) {
    //         return $logger->log('Test');
    //     });
    //     $this->assertEquals('Log: Test', $result);
    // }

    // public function testDecorate(): void
    // {
    //     $this->container->bind(UserService::class, UserService::class);
    //     $this->container->decorate(UserService::class, new CustomDecorator());

    //     $userService = $this->container->make(UserService::class);
    //     $this->assertTrue(isset($userService->decorated), "UserService should be decorated and have 'decorated' property set.");
    // }

    // public function testAlias(): void
    // {
    //     $this->container->alias(LoggerServiceContract::class, 'logger');
    //     $resolvedOriginal = $this->container->make(LoggerServiceContract::class);
    //     $resolvedAlias = $this->container->make('logger');
    //     $this->assertSame($resolvedOriginal, $resolvedAlias, "Alias should reference the same LoggerService instance.");
    // }

    private function resetContainer(): void
    {
        $instanceStore = new InstanceStore();
        $bindingRegistry = new BindingRegistry();
        $decoratorRegistry = new DecoratorRegistry();
        $dependencyInjectionResolver = new DependencyInjectionResolver(
            $instanceStore,
            $bindingRegistry,
            $decoratorRegistry,
        );

        $this->container = new Container($dependencyInjectionResolver);
    }

    protected function tearDown(): void
    {
        $this->resetContainer();
    }
}
