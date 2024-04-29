<?php

declare(strict_types=1);

namespace KaririCode\Container\Tests\Exceptions;

use KaririCode\Container\Exceptions\DecoratorRegistryException;
use PHPUnit\Framework\TestCase;

final class DecoratorRegistryExceptionTest extends TestCase
{
    public function testInvalidAbstract(): void
    {
        $exception = DecoratorRegistryException::invalidAbstract('ServiceName');
        $this->assertInstanceOf(DecoratorRegistryException::class, $exception);
        $this->assertEquals("Invalid abstract name: 'ServiceName'.", $exception->getMessage());
    }

    public function testInvalidDecorator(): void
    {
        $exception = DecoratorRegistryException::invalidDecorator('SomeDecorator', 'ServiceType');
        $this->assertInstanceOf(DecoratorRegistryException::class, $exception);
        $this->assertEquals("Invalid decorator [SomeDecorator] for type [ServiceType]", $exception->getMessage());
    }

    public function testClassDoesNotExist(): void
    {
        $exception = DecoratorRegistryException::classDoesNotExist('NonExistentClass');
        $this->assertInstanceOf(DecoratorRegistryException::class, $exception);
        $this->assertEquals("The class [NonExistentClass] does not exist.", $exception->getMessage());
    }
}
