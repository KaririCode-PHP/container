<?php

namespace KaririCode\Container\Helpers;

trait MethodValidatorTrait
{
    private function isMethodCallable(callable $callable): bool
    {
        if (!$this->hasValidCallableStructure($callable)) {
            return false;
        }

        list($target, $methodName) = $callable;

        return $this->isTargetValidObjectOrClass($target)
            && $this->isMethodNameValid($methodName)
            && $this->doesMethodExist($target, $methodName);
    }

    private function hasValidCallableStructure(callable $callable): bool
    {
        return count($callable) === 2;
    }

    private function isTargetValidObjectOrClass($target): bool
    {
        return is_object($target) || class_exists($target);
    }

    private function isMethodNameValid($methodName): bool
    {
        return is_string($methodName);
    }

    private function doesMethodExist($target, string $methodName): bool
    {
        return method_exists($target, $methodName);
    }
}
