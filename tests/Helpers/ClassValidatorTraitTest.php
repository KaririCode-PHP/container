<?php

declare(strict_types=1);

namespace KaririCode\Container\Tests\Helpers;

use KaririCode\Container\Helpers\ClassValidatorTrait;
use PHPUnit\Framework\TestCase;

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
}
