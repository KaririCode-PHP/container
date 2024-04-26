<?php

declare(strict_types=1);

namespace KaririCode\Container\Tests\Example\Decorators\Resolvers;

use KaririCode\Container\Contracts\BindingRegistry;
use KaririCode\Container\Contracts\DependencyInjectionResolver;
use KaririCode\Container\Exceptions\DependencyInjectionResolverException;
use KaririCode\Container\Resolution\Resolvers\ConstructorParameterResolver;
use KaririCode\Container\Tests\Example\Services\Database\DatabaseService;
use KaririCode\Container\Tests\Example\Services\Contracts\DatabaseService as DatabaseServiceContract;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use ReflectionNamedType;
use ReflectionParameter;

final class ConstructorParameterResolverTest extends TestCase
{
    private BindingRegistry $bindingRegistry;
    private DependencyInjectionResolver|MockObject $dependencyInjectionResolver;
    private ConstructorParameterResolver $resolver;

    protected function setUp(): void
    {
        // Mocking the dependencies
        $this->bindingRegistry = $this->createMock(BindingRegistry::class);
        $this->dependencyInjectionResolver = $this->createMock(DependencyInjectionResolver::class);
        $this->resolver = new ConstructorParameterResolver($this->bindingRegistry, $this->dependencyInjectionResolver);
    }

    public function testResolveConstructorParametersSuccess(): void
    {
        $parameterName = 'param1';
        $parameters = [$parameterName => 'value1'];

        $reflectionParameter = $this->createMock(ReflectionParameter::class);
        $reflectionParameter->method('getName')->willReturn($parameterName);
        $reflectionParameter->method('getType')->willReturn(null);

        $resolvedParameters = $this->resolver->resolveConstructorParameters(
            [$reflectionParameter],
            $parameters
        );

        $this->assertCount(1, $resolvedParameters);
        $this->assertSame('value1', $resolvedParameters[0]);
    }

    public function testResolveConstructorParametersDefault(): void
    {
        $parameterName = 'param2';

        $reflectionParameter = $this->createMock(ReflectionParameter::class);
        $reflectionParameter->method('getName')->willReturn($parameterName);
        $reflectionParameter->method('getType')->willReturn(null);
        $reflectionParameter->method('isDefaultValueAvailable')->willReturn(true);
        $reflectionParameter->method('getDefaultValue')->willReturn('default_value');

        $resolvedParameters = $this->resolver->resolveConstructorParameters(
            [$reflectionParameter],
            []
        );

        $this->assertCount(1, $resolvedParameters);
        $this->assertSame('default_value', $resolvedParameters[0]);
    }

    public function testResolveConstructorParametersThrowsExceptionForMissingRequired(): void
    {
        $parameterName = 'param3';

        $reflectionParameter = $this->createMock(ReflectionParameter::class);
        $reflectionParameter->method('getName')->willReturn($parameterName);
        $reflectionParameter->method('getType')->willReturn(null);
        $reflectionParameter->method('isDefaultValueAvailable')->willReturn(false);

        $this->expectException(DependencyInjectionResolverException::class);
        $this->expectExceptionMessage("The parameter [param3] is invalid in the context of Constructor.");

        $this->resolver->resolveConstructorParameters(
            [$reflectionParameter],
            []
        );
    }

    public function testResolveConstructorParametersResolveDependency(): void
    {
        $reflectionType = $this->createMock(ReflectionNamedType::class);
        $reflectionType->method('getName')->willReturn(DatabaseServiceContract::class);

        $reflectionParameter = $this->createMock(ReflectionParameter::class);
        $reflectionParameter->method('getType')->willReturn($reflectionType);

        $resolvedInstance = new DatabaseService();

        $this->dependencyInjectionResolver
            ->method('make')
            ->willReturn($resolvedInstance);

        $resolvedParameters = $this->resolver->resolveConstructorParameters(
            [$reflectionParameter],
            []
        );

        $this->assertCount(1, $resolvedParameters);
        $this->assertSame($resolvedInstance, $resolvedParameters[0]);
    }

    public function testResolveConstructorParametersThrowsExceptionForNonExistentClass(): void
    {
        $reflectionType = $this->createMock(ReflectionNamedType::class);
        $reflectionType->method('getName')->willReturn('NonExistentClass');

        $reflectionParameter = $this->createMock(ReflectionParameter::class);
        $reflectionParameter->method('getType')->willReturn($reflectionType);

        $this->expectException(DependencyInjectionResolverException::class);
        $this->expectExceptionMessage("The class [NonExistentClass] does not exist.");

        $this->resolver->resolveConstructorParameters(
            [$reflectionParameter],
            []
        );
    }
}
