<?php

declare(strict_types=1);

use KaririCode\Container\Bindings\BindingRegistry;
use KaririCode\Container\Container;
use KaririCode\Container\ContainerBuilder;
use KaririCode\Container\Exceptions\DependencyInjectionResolverException;
use KaririCode\Container\Instances\InstanceStore;
use KaririCode\Container\Resolution\Decorators\DecoratorRegistry;
use KaririCode\Container\Resolution\Resolvers\DependencyInjectionResolver;
use KaririCode\Container\Tests\Example\Decorators\CustomDecorator;
use KaririCode\Container\Tests\Example\Services\Contracts\LoggerService as LoggerServiceContract;
use KaririCode\Container\Tests\Example\Services\Database\DatabaseService;
use KaririCode\Container\Tests\Example\Services\Logging\LoggerService;
use PHPUnit\Framework\TestCase;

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

    // singleton() with a class name stored the instance twice and failed
    // with "Instance [...] already exists"; the singleton is now one object.
    public function testSingleton(): void
    {
        $this->container->singleton(LoggerServiceContract::class, LoggerService::class);

        $first = $this->container->make(LoggerServiceContract::class);

        $this->assertInstanceOf(LoggerService::class, $first);
        $this->assertSame($first, $this->container->make(LoggerServiceContract::class));
    }

    // A factory made getSingleton() return a Closure through a ?string type.
    public function testSingletonBoundToAFactory(): void
    {
        $this->container->singleton(LoggerServiceContract::class, fn () => new LoggerService());

        $first = $this->container->make(LoggerServiceContract::class);

        $this->assertSame($first, $this->container->make(LoggerServiceContract::class));
    }

    public function testSingletonWithoutAConcrete(): void
    {
        $this->container->singleton(LoggerService::class);

        $this->assertSame($this->container->make(LoggerService::class), $this->container->make(LoggerService::class));
    }

    // Constructor injection followed the binding itself and built a new
    // object each time, so a singleton was not shared with its dependants.
    public function testASingletonIsSharedThroughConstructorInjection(): void
    {
        $this->container->singleton(LoggerServiceContract::class, LoggerService::class);

        $first = $this->container->make(ReportService::class);
        $second = $this->container->make(ReportService::class);

        $this->assertSame($first->logger, $second->logger);
        $this->assertSame($this->container->make(LoggerServiceContract::class), $first->logger);
    }

    // ReflectionMethod::invokeArgs() got the class name of a static method.
    public function testCallAStaticMethod(): void
    {
        $this->assertSame(42, $this->container->call([StaticTool::class, 'answer']));
        $this->assertSame(10, $this->container->call([StaticTool::class, 'answer'], ['factor' => 5]));
    }

    // Registering a decorator instance threw a TypeError under strict types.
    public function testDecorateWithAnInstance(): void
    {
        $this->container->decorate(LoggerService::class, new CustomDecorator());

        $this->assertInstanceOf(CustomDecorator::class, $this->container->make(LoggerService::class));
    }

    // Decorators registered for an abstract applied only when the abstract
    // was its own concrete class.
    public function testDecoratorsRegisteredForAnInterfaceApplyToItsBinding(): void
    {
        $this->container->bind(LoggerServiceContract::class, LoggerService::class);
        $this->container->decorate(LoggerServiceContract::class, CustomDecorator::class);

        $this->assertInstanceOf(CustomDecorator::class, $this->container->make(LoggerServiceContract::class));
    }

    public function testAFactoryThatReturnsNoObjectIsReported(): void
    {
        $this->container->bind(LoggerServiceContract::class, fn () => 'not an object');

        $this->expectException(DependencyInjectionResolverException::class);
        $this->expectExceptionMessage('The factory bound to [' . LoggerServiceContract::class . '] returned string, not an object.');

        $this->container->make(LoggerServiceContract::class);
    }

    // A union-typed parameter reached a ?ReflectionNamedType parameter and
    // threw a TypeError instead of taking its default.
    public function testAUnionTypedParameterTakesItsDefault(): void
    {
        $this->assertSame(7, $this->container->make(UnionTypedService::class)->id);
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

    public function testCall(): void
    {
        $this->container->call(function (LoggerService $logger) {
            return $logger->log('Test');
        });

        $this->expectOutputString("[info] Test\n");

    }

    public function testDecorate(): void
    {
        $this->container->decorate(LoggerService::class, CustomDecorator::class);

        $decoratedLogger = $this->container->make(LoggerService::class);

        $this->assertInstanceOf(CustomDecorator::class, $decoratedLogger);
        $this->expectOutputString("Custom: [info] Test Log\n");
        $decoratedLogger->log("Test Log");
    }

    public function testAlias(): void
    {

        $this->container->alias(DatabaseService::class, 'DBAlias');
        $retrievedAbstract = $this->container->instanceStore->getAlias('DBAlias');

        $this->assertEquals(DatabaseService::class, $retrievedAbstract);
    }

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

final class ReportService
{
    public function __construct(public readonly LoggerServiceContract $logger)
    {
    }
}

final class StaticTool
{
    public static function answer(int $factor = 21): int
    {
        return $factor * 2;
    }
}

final class UnionTypedService
{
    public function __construct(public readonly int|string $id = 7)
    {
    }
}
