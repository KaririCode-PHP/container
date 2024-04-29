<?php

declare(strict_types=1);

namespace KaririCode\Container\Tests\Exceptions;

use KaririCode\Container\Exceptions\DependencyInjectionResolverException;
use KaririCode\Container\Tests\Example\Services\Database\DatabaseService;
use PHPUnit\Framework\TestCase;

final class DependencyInjectionResolverExceptionTest extends TestCase
{
    public function testInvalidCallableStructure(): void
    {
        $databaseService = new DatabaseService();
        $callable = [$databaseService, 'query']; // Creating a callable from the DatabaseService instance and its query method

        $exception = DependencyInjectionResolverException::invalidCallableStructure('DatabaseService querying', $callable);
        $this->assertInstanceOf(DependencyInjectionResolverException::class, $exception);

        // Convert callable to a readable string for assert (JSON encode handles arrays containing object and string method name)
        $callableDescription = json_encode($callable, JSON_THROW_ON_ERROR);
        $this->assertStringContainsString("Invalid callable structure in DatabaseService querying. Given callable: $callableDescription", $exception->getMessage());
    }

    public function testClassDoesNotExist(): void
    {
        $exception = DependencyInjectionResolverException::classDoesNotExist('NonExistentClass');
        $this->assertInstanceOf(DependencyInjectionResolverException::class, $exception);
        $this->assertEquals("The class [NonExistentClass] does not exist.", $exception->getMessage());
    }

    public function testReflectionError(): void
    {
        $previous = new \ReflectionException("Reflection error occurred");
        $exception = DependencyInjectionResolverException::reflectionError('SomeClass', $previous);
        $this->assertInstanceOf(DependencyInjectionResolverException::class, $exception);
        $this->assertEquals("Error resolving the target [SomeClass]: Reflection error occurred", $exception->getMessage());
        $this->assertSame($previous, $exception->getPrevious());
    }

    public function testInvalidParameter(): void
    {
        $exception = DependencyInjectionResolverException::invalidParameter('paramName', 'TestMethod');
        $this->assertInstanceOf(DependencyInjectionResolverException::class, $exception);
        $this->assertEquals("The parameter [paramName] is invalid in the context of TestMethod.", $exception->getMessage());
    }
}
