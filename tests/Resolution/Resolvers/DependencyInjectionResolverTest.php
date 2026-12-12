<?php

declare(strict_types=1);

namespace KaririCode\Container\Tests\Resolution\Resolvers;

use KaririCode\Container\Bindings\BindingRegistry;
use KaririCode\Container\Exceptions\DependencyInjectionResolverException;
use KaririCode\Container\Instances\InstanceStore;
use KaririCode\Container\Resolution\Decorators\DecoratorRegistry;
use KaririCode\Container\Resolution\Resolvers\DependencyInjectionResolver;
use KaririCode\Container\Tests\Example\Circular\First;
use KaririCode\Container\Tests\Example\Circular\Second;
use KaririCode\Container\Tests\Example\Circular\SelfDependent;
use KaririCode\Container\Tests\Example\Decorators\CustomDecorator;
use KaririCode\Container\Tests\Example\Services\Contracts\DatabaseService as DatabaseServiceContract;
use KaririCode\Container\Tests\Example\Services\Contracts\LoggerService as LoggerServiceContract;
use KaririCode\Container\Tests\Example\Services\Database\DatabaseService;
use KaririCode\Container\Tests\Example\Services\Logging\LoggerService;
use KaririCode\Container\Tests\Example\Services\User\UserService;
use PHPUnit\Framework\TestCase;

// These tests used to configure a mock of DependencyInjectionResolver and
// assert what the mock returned; they run the real resolver now.
final class DependencyInjectionResolverTest extends TestCase
{
    private InstanceStore $instanceStore;
    private BindingRegistry $bindingRegistry;
    private DecoratorRegistry $decoratorRegistry;
    private DependencyInjectionResolver $resolver;

    protected function setUp(): void
    {
        $this->instanceStore = new InstanceStore();
        $this->bindingRegistry = new BindingRegistry();
        $this->decoratorRegistry = new DecoratorRegistry();
        $this->resolver = new DependencyInjectionResolver(
            $this->instanceStore,
            $this->bindingRegistry,
            $this->decoratorRegistry,
        );
    }

    public function testMakeReturnsAStoredInstance(): void
    {
        $existing = new LoggerService();
        $this->instanceStore->instance(LoggerServiceContract::class, $existing);

        $this->assertSame($existing, $this->resolver->make(LoggerServiceContract::class));
    }

    public function testMakeBuildsAClassWithItsDependencies(): void
    {
        $this->bindingRegistry->bind(LoggerServiceContract::class, LoggerService::class);
        $this->bindingRegistry->bind(DatabaseServiceContract::class, DatabaseService::class);

        $first = $this->resolver->make(UserService::class);

        $this->assertInstanceOf(UserService::class, $first);
        $this->assertNotSame($first, $this->resolver->make(UserService::class));
    }

    public function testMakeFollowsAnAlias(): void
    {
        $this->instanceStore->alias(LoggerService::class, 'logger');

        $this->assertInstanceOf(LoggerService::class, $this->resolver->make('logger'));
    }

    public function testResolveBindingAppliesDecorators(): void
    {
        $this->decoratorRegistry->registerDecorator(LoggerService::class, CustomDecorator::class);

        $this->assertInstanceOf(CustomDecorator::class, $this->resolver->make(LoggerService::class));
    }

    public function testResolveBindingWithParameters(): void
    {
        $this->bindingRegistry->bind(Greeting::class, null, ['text' => 'from the binding']);

        $this->assertSame('from the binding', $this->resolver->make(Greeting::class)->text);
        $this->assertSame('from make', $this->resolver->make(Greeting::class, ['text' => 'from make'])->text);
    }

    public function testResolveBindingThrowsExceptionForAnUnknownClass(): void
    {
        $this->expectException(DependencyInjectionResolverException::class);
        $this->expectExceptionMessage('The class [InvalidService] does not exist.');

        $this->resolver->make('InvalidService');
    }

    public function testMakeStoresASingleton(): void
    {
        $this->bindingRegistry->singleton(LoggerServiceContract::class, LoggerService::class);

        $first = $this->resolver->make(LoggerServiceContract::class);

        $this->assertSame($first, $this->resolver->make(LoggerServiceContract::class));
        $this->assertSame($first, $this->instanceStore->getInstance(LoggerServiceContract::class));
    }

    public function testCallResolvesCallable(): void
    {
        $response = $this->resolver->call(
            fn (string $name, LoggerService $logger): string => "Hello, {$name}! " . $logger::class,
            ['name' => 'World'],
        );

        $this->assertSame('Hello, World! ' . LoggerService::class, $response);
    }

    public function testGettersReturnTheCollaborators(): void
    {
        $this->assertSame($this->bindingRegistry, $this->resolver->getBindingRegistry());
        $this->assertSame($this->instanceStore, $this->resolver->getInstanceStore());
        $this->assertSame($this->decoratorRegistry, $this->resolver->getDecoratorRegistry());
    }

    public function testACircularDependencyFailsWithTheChainInsteadOfRecursing(): void
    {
        $this->expectException(DependencyInjectionResolverException::class);
        $this->expectExceptionMessage('Circular dependency: ' . First::class . ' -> ' . Second::class . ' -> ' . First::class . '.');

        $this->resolver->make(First::class);
    }

    public function testAClassThatNeedsItselfFails(): void
    {
        $this->expectException(DependencyInjectionResolverException::class);
        $this->expectExceptionMessage('Circular dependency: ' . SelfDependent::class . ' -> ' . SelfDependent::class . '.');

        $this->resolver->make(SelfDependent::class);
    }

    public function testTheResolverRecoversAfterACircularDependency(): void
    {
        try {
            $this->resolver->make(First::class);
            self::fail('A circular dependency must throw.');
        } catch (DependencyInjectionResolverException) {
        }

        self::assertInstanceOf(LoggerService::class, $this->resolver->make(LoggerService::class));
    }
}

final class Greeting
{
    public function __construct(public readonly string $text) {}

}
