<?php

declare(strict_types=1);

namespace KaririCode\Container\Helpers;

use Closure;
use KaririCode\Container\Exceptions\DependencyInjectionResolverException;
use ReflectionClass;
use ReflectionFunction;
use ReflectionMethod;
use ReflectionNamedType;
use ReflectionType;

/**
 * @internal
 */
trait ReflectionUtilsTrait
{
    /**
     * @phpstan-assert-if-true ReflectionNamedType $paramType
     *
     * @psalm-assert-if-true ReflectionNamedType $paramType
     */
    private function isClassOrInterface(?ReflectionType $paramType): bool
    {
        return $paramType instanceof ReflectionNamedType && ! $paramType->isBuiltin();
    }

    private function doesClassExist(string $abstract): bool
    {
        return interface_exists($abstract) || class_exists($abstract);
    }

    /**
     * @param callable(mixed...): mixed $callable
     */
    private function getCallableReflection(callable $callable): ReflectionFunction|ReflectionMethod
    {
        if (\is_array($callable)) {
            return new ReflectionMethod($callable[0], $callable[1]);
        }

        return new ReflectionFunction(Closure::fromCallable($callable));
    }

    /**
     * @return ReflectionClass<object>
     */
    private function getReflectionClass(string $concrete): ReflectionClass
    {
        if (! class_exists($concrete)) {
            throw DependencyInjectionResolverException::classDoesNotExist($concrete);
        }

        return new ReflectionClass($concrete);
    }
}
