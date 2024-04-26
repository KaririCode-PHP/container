<?php

namespace KaririCode\Container\Helpers;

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
}
