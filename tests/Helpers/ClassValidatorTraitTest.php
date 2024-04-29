<?php

declare(strict_types=1);

namespace KaririCode\Container\Tests\Helpers;

use PHPUnit\Framework\TestCase;
use KaririCode\Container\Helpers\ClassValidatorTrait;
use ReflectionFunction;
use ReflectionMethod;
use stdClass;

final class ClassValidatorTraitTest extends TestCase
{
    use ClassValidatorTrait;

    public function testIsClassReferenceValid(): void
    {
        $this->assertTrue($this->isClassReferenceValid(TestCase::class));
        $this->assertFalse($this->isClassReferenceValid('NonExistentClass'));
    }

    public function testIsSubclassOfClass(): void
    {
        $this->assertTrue($this->isSubclassOfClass(ClassValidatorTraitTest::class, TestCase::class));
        $this->assertFalse($this->isSubclassOfClass(TestCase::class, ClassValidatorTraitTest::class));
        $this->assertFalse($this->isSubclassOfClass('NonExistentClass', TestCase::class));
    }

    public function testIsReflectorValid(): void
    {
        $reflectionFunction = new ReflectionFunction(function () {});
        $reflectionMethod = new ReflectionMethod($this, 'testIsReflectorValid');
        $this->assertTrue($this->isReflectorValid($reflectionFunction));
        $this->assertTrue($this->isReflectorValid($reflectionMethod));
        $this->assertFalse($this->isReflectorValid(new stdClass()));
    }

    public function testIsCallableValid(): void
    {
        $callable = function () {};
        $this->assertTrue($this->isCallableValid($callable));
        $this->assertFalse($this->isCallableValid('nonCallableString'));
    }

    public function testAreResolvedParametersValid(): void
    {
        $this->assertTrue($this->areResolvedParametersValid(['param1', 'param2']));
        $this->assertFalse($this->areResolvedParametersValid([]));
    }
}
