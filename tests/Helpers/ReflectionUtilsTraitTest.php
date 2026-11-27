<?php

declare(strict_types=1);

namespace KaririCode\Container\Tests\Helpers;

use DateTime;
use KaririCode\Container\Exceptions\DependencyInjectionResolverException;
use KaririCode\Container\Helpers\ReflectionUtilsTrait;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionFunction;
use ReflectionMethod;
use ReflectionNamedType;

final class ReflectionUtilsTraitTest extends TestCase
{
    use ReflectionUtilsTrait;

    private function createReflectionNamedType(string $functionName, int $paramIndex = 0): ?ReflectionNamedType
    {
        $refFunc = new ReflectionFunction($functionName);
        $params = $refFunc->getParameters();

        return $params[$paramIndex]->getType();
    }

    public function testIsClassOrInterfaceWithNull(): void
    {
        $this->assertFalse($this->isClassOrInterface(null));
    }

    public function testIsClassOrInterfaceWithClassType(): void
    {
        $type = $this->createReflectionNamedType('array_push', 1);
        $this->assertFalse($this->isClassOrInterface($type));
    }

    public function testIsClassOrInterfaceWithBuiltInType(): void
    {
        $type = $this->createReflectionNamedType('strlen');
        $this->assertFalse($this->isClassOrInterface($type));
    }

    public function testDoesClassExistWithExistingClass(): void
    {
        $this->assertTrue($this->doesClassExist(DateTime::class));
    }

    public function testDoesClassExistWithNonExistingClass(): void
    {
        $this->assertFalse($this->doesClassExist('NonExistentClass'));
    }

    public function testGetCallableReflectionWithArrayCallable(): void
    {
        $callable = [$this, 'testIsClassOrInterfaceWithClassType'];
        $reflection = $this->getCallableReflection($callable);
        $this->assertInstanceOf(ReflectionMethod::class, $reflection);
    }

    public function testGetCallableReflectionWithClosure(): void
    {
        $callable = function () {
            return 'Hello';
        };
        $reflection = $this->getCallableReflection($callable);
        $this->assertInstanceOf(ReflectionFunction::class, $reflection);
    }

    public function testGetReflectionClassWithExistingClass(): void
    {
        $reflection = $this->getReflectionClass(DateTime::class);
        $this->assertInstanceOf(ReflectionClass::class, $reflection);
    }

    public function testGetReflectionClassWithNonExistingClass(): void
    {
        $this->expectException(DependencyInjectionResolverException::class);
        $this->getReflectionClass('NonExistentClass');
    }
}
