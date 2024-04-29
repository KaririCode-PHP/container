<?php

declare(strict_types=1);

namespace KaririCode\Container\Tests\Exceptions;

use KaririCode\Container\Exceptions\InstanceStoreException;
use PHPUnit\Framework\TestCase;

final class InstanceStoreExceptionTest extends TestCase
{
    public function testInvalidAbstract(): void
    {
        $exception = InstanceStoreException::invalidAbstract('ServiceName');
        $this->assertInstanceOf(InstanceStoreException::class, $exception);
        $this->assertEquals("Invalid abstract: ServiceName", $exception->getMessage());
    }

    public function testInstanceAlreadyExists(): void
    {
        $exception = InstanceStoreException::instanceAlreadyExists('ServiceName');
        $this->assertInstanceOf(InstanceStoreException::class, $exception);
        $this->assertEquals("Instance [ServiceName] already exists.", $exception->getMessage());
    }

    public function testInvalidAlias(): void
    {
        $exception = InstanceStoreException::invalidAlias('SomeAlias');
        $this->assertInstanceOf(InstanceStoreException::class, $exception);
        $this->assertEquals("Invalid alias: SomeAlias", $exception->getMessage());
    }

    public function testAliasAlreadyExists(): void
    {
        $exception = InstanceStoreException::aliasAlreadyExists('SomeAlias');
        $this->assertInstanceOf(InstanceStoreException::class, $exception);
        $this->assertEquals("Alias [SomeAlias] already exists.", $exception->getMessage());
    }
}
