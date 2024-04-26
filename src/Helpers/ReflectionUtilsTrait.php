<?php

declare(strict_types=1);

namespace KaririCode\Container\Helpers;

use ReflectionFunction;
use ReflectionMethod;
use ReflectionNamedType;

trait ReflectionUtilsTrait
{
    private function isClassOrInterface(?ReflectionNamedType $paramType): bool
    {
        return $paramType && !$paramType->isBuiltin();
    }

    private function doesClassExist(string $abstract): bool
    {
        return interface_exists($abstract) || class_exists($abstract);
    }

    private function getCallableReflection(callable $callable): ReflectionFunction|ReflectionMethod
    {
        if (is_array($callable)) {
            return new ReflectionMethod($callable[0], $callable[1]);
        }

        return new ReflectionFunction(\Closure::fromCallable($callable));
    }
}
