<?php

declare(strict_types=1);

namespace KaririCode\Container\Tests\Bindings;

use KaririCode\Container\Bindings\BindingRegistry;
use KaririCode\Container\Exceptions\BindingRegistryException;
use PHPUnit\Framework\TestCase;
use stdClass;

final class BindingValidationTraitTest extends TestCase
{
    private BindingRegistry $bindingRegistry;

    protected function setUp(): void
    {
        $this->bindingRegistry = new BindingRegistry();
    }

    public function testValidConcreteClass(): void
    {
        $className = stdClass::class;

        $this->bindingRegistry->bind('example', $className);

        $binding = $this->bindingRegistry->getBinding('example');

        $this->assertIsArray($binding);
        $this->assertArrayHasKey('concrete', $binding);
        $this->assertEquals($className, $binding['concrete']);
    }

    public function testThrowsExceptionForNonExistentClass(): void
    {
        $this->expectException(BindingRegistryException::class);
        $this->expectExceptionMessage("Cannot resolve or instantiate class/interface: NonExistentClass");

        $this->bindingRegistry->bind('example', 'NonExistentClass');
    }
}
