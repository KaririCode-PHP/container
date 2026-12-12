<?php

declare(strict_types=1);

namespace KaririCode\Container\Helpers;

/**
 * @internal
 */
trait ClassValidatorTrait
{
    /**
     * @phpstan-assert-if-true class-string $className
     *
     * @psalm-assert-if-true class-string $className
     */
    private function isClassReferenceValid(string $className): bool
    {
        return class_exists($className);
    }

    /**
     * @param class-string $baseClassName
     */
    private function isSubclassOfClass(string $className, string $baseClassName): bool
    {
        if (! $this->isClassReferenceValid($className)) {
            return false;
        }

        return is_subclass_of($className, $baseClassName);
    }
}
