<?php

namespace KaririCode\Container\Resolution\Resolvers;

use Closure;
use ReflectionFunction;
use ReflectionMethod;
use ReflectionNamedType;

trait ParameterResolverTrait
{
    private function isParameterAvailable(string $paramName, array $parameters): bool
    {
        return array_key_exists($paramName, $parameters);
    }

    private function isClassOrInterface(?ReflectionNamedType $paramType): bool
    {
        return $paramType && !$paramType->isBuiltin();
    }

    private function doesClassExist(string $abstract): bool
    {
        return interface_exists($abstract) || class_exists($abstract);
    }

    private function getCallableReflection(
        callable $callable
    ): ReflectionFunction|ReflectionMethod {
        if (is_array($callable)) {
            return new ReflectionMethod($callable[0], $callable[1]);
        }
        return new ReflectionFunction(Closure::fromCallable($callable));

    }
}
