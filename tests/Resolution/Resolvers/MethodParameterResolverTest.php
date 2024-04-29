<?php

declare(strict_types=1);

namespace KaririCode\Container\Tests\Resolution\Resolvers;

use KaririCode\Container\Bindings\BindingRegistry;
use KaririCode\Container\Exceptions\DependencyInjectionResolverException;
use KaririCode\Container\Instances\InstanceStore;
use KaririCode\Container\Resolution\Decorators\DecoratorRegistry;
use KaririCode\Container\Resolution\Resolvers\DependencyInjectionResolver;
use KaririCode\Container\Resolution\Resolvers\MethodParameterResolver;
use KaririCode\Container\Tests\Example\Services\User\UserService;
use KaririCode\Container\Tests\Example\Services\Database\DatabaseService;
use KaririCode\Container\Tests\Example\Services\Logging\LoggerService;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

final class MethodParameterResolverTest extends TestCase
{
    private MethodParameterResolver $resolver;
    private ReflectionMethod $invokeMethodReflection;

    protected function setUp(): void
    {
        $instanceStore = new InstanceStore();
        $bindingRegistry = new BindingRegistry();
        $decoratorRegistry = new DecoratorRegistry();
        $dependencyInjectionResolver = new DependencyInjectionResolver(
            $instanceStore,
            $bindingRegistry,
            $decoratorRegistry,
        );

        $this->resolver = new MethodParameterResolver($dependencyInjectionResolver);
        $this->invokeMethodReflection = new ReflectionMethod(MethodParameterResolver::class, 'invokeMethod');
        $this->invokeMethodReflection->setAccessible(true);
    }

    public function testResolveCallableWithoutParameters(): void
    {
        $callable = function () {
            return 'Hello, World!';
        };

        $result = $this->resolver->resolveCallable($callable);
        $this->assertEquals('Hello, World!', $result);
    }

    public function testResolveCallableWithProvidedParameters(): void
    {
        $callable = function (string $name, int $age) {
            return "Hello, {$name}! You are {$age} years old.";
        };

        $parameters = [
            'name' => 'John',
            'age' => 30,
        ];

        $result = $this->resolver->resolveCallable($callable, $parameters);
        $this->assertEquals('Hello, John! You are 30 years old.', $result);
    }

    public function testResolveCallableWithDefaultValues(): void
    {
        $callable = function (string $name = 'Guest', int $age = 25) {
            return "Hello, {$name}! You are {$age} years old.";
        };

        $result = $this->resolver->resolveCallable($callable);
        $this->assertEquals('Hello, Guest! You are 25 years old.', $result);
    }

    public function testResolveCallableWithClassDependency(): void
    {
        $callable = function (LoggerService $logger) {
            $logger->log('Hello, World!', 'info');
        };

        $this->resolver->resolveCallable($callable);
        $this->expectOutputString("[info] Hello, World!\n");
    }

    public function testInvokeMethodWithValidArrayCallable(): void
    {
        $logger = new LoggerService();
        $callable = [$logger, 'log'];

        $reflectionMethod = new ReflectionMethod(LoggerService::class, 'log');
        $resolvedParams = ['Test message', 'info'];

        $this->expectOutputString("[info] Test message\n"); // Adjust according to the actual output format of LoggerService::log
        $result = $this->invokeMethodReflection->invoke($this->resolver, $reflectionMethod, $callable, $resolvedParams);

        $this->assertNull($result);
    }


    public function testInvokeMethodWithValidUserServiceMethod(): void
    {
        $logger = new LoggerService();
        $database = new DatabaseService();

        $userService = new UserService($logger, $database);
        $callable = [$userService, 'createUser'];

        $reflectionMethod = new ReflectionMethod(UserService::class, 'createUser');
        $resolvedParams = ['Test User', 'test@example.com'];

        $this->expectOutputString("[info] User created: Test User (test@example.com)\n"); // Assuming this would be the output
        $result = $this->invokeMethodReflection->invoke($this->resolver, $reflectionMethod, $callable, $resolvedParams);

        $this->assertTrue($result);
    }


    public function testResolveCallableWithMissingParameterThrowsException(): void
    {
        $callable = function (string $name) {
            return "Hello, {$name}!";
        };

        $this->expectException(DependencyInjectionResolverException::class);
        $this->expectExceptionMessage("The parameter [name] is invalid in the context of Callable.");

        $this->resolver->resolveCallable($callable);
    }
}
