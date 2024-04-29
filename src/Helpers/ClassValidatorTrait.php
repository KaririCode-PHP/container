<?php

namespace KaririCode\Container\Helpers;

use ReflectionFunction;
use ReflectionMethod;

trait ClassValidatorTrait
{
    private function isClassReferenceValid(string $className): bool
    {
        return is_string($className) && class_exists($className);
    }

    private function isSubclassOfClass(string $className, string $baseClassName): bool
    {
        if (!$this->isClassReferenceValid($className)) {
            return false;
        }

        return is_subclass_of($className, $baseClassName);
    }

    private function isReflectorValid(mixed $reflector): bool
    {
        return $reflector instanceof ReflectionFunction || $reflector instanceof ReflectionMethod;
    }

    private function isCallableValid($callable): bool
    {
        return is_callable($callable);
    }

    private function areResolvedParametersValid(array $resolvedParams): bool
    {
        return !empty($resolvedParams);
    }
}
