<?php

namespace KaririCode\Container\Helpers;

trait MethodValidatorTrait
{
    private function isMethodCallable(callable $callable): bool
    {
        return is_callable($callable);
    }

    private function hasValidCallableStructure(callable $callable): bool
    {
        return is_array($callable) && count($callable) === 2;
    }

    private function isTargetValidObjectOrClass($target): bool
    {
        return is_object($target) || class_exists($target);
    }

    private function doesMethodExist($target, string $methodName): bool
    {
        return method_exists($target, $methodName);
    }
}
