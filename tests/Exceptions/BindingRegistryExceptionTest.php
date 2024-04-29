<?php

declare(strict_types=1);

namespace KaririCode\Container\Tests\Exceptions;

use KaririCode\Container\Exceptions\BindingRegistryException;
use PHPUnit\Framework\TestCase;

final class BindingRegistryExceptionTest extends TestCase
{
    public function testInvalidAbstract(): void
    {
        $exception = BindingRegistryException::invalidAbstract('ServiceName');
        $this->assertInstanceOf(BindingRegistryException::class, $exception);
        $this->assertEquals("Invalid abstract name: 'ServiceName'.", $exception->getMessage());
    }

    public function testNonInstantiable(): void
    {
        $exception = BindingRegistryException::nonInstantiable('NonInstantiableClass');
        $this->assertInstanceOf(BindingRegistryException::class, $exception);
        $this->assertEquals("The target [NonInstantiableClass] cannot be instantiated.", $exception->getMessage());
    }

    public function testInvalidCallable(): void
    {
        $exception = BindingRegistryException::invalidCallable();
        $this->assertInstanceOf(BindingRegistryException::class, $exception);
        $this->assertEquals("Invalid callable type", $exception->getMessage());
    }

    public function testUnresolvableType(): void
    {
        $exception = BindingRegistryException::unresolvableType('UnknownClass');
        $this->assertInstanceOf(BindingRegistryException::class, $exception);
        $this->assertEquals("Cannot resolve or instantiate class/interface: UnknownClass", $exception->getMessage());
    }
}
