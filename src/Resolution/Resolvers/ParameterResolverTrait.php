<?php

declare(strict_types=1);
/*
 * This file is part of the KaririCode Framework.
 *
 * @author Walmir Silva <community@kariricode.club>
 * @link https://kariricode.org/
 *
 * @since 1.0.0
 */

namespace KaririCode\Container\Resolution\Resolvers;

use Closure;
use ReflectionFunction;
use ReflectionMethod;
use ReflectionNamedType;

/*
 * Trait ParameterResolverTrait
 *
 * The ParameterResolverTrait provides utility methods for resolving parameters
 * in the dependency injection container.
 */
trait ParameterResolverTrait
{
    /*
     * Checks if a parameter is available in the provided parameters array.
     *
     * @param string $paramName The name of the parameter.
     * @param array $parameters The array of provided parameters.
     *
     * @return bool True if the parameter is available, false otherwise.
     */
    private function isParameterAvailable(string $paramName, array $parameters): bool
    {
        return array_key_exists($paramName, $parameters);
    }

    /*
     * Checks if the given parameter type is a class or an interface.
     *
     * @param ReflectionNamedType|null $paramType The parameter type.
     *
     * @return bool True if the parameter type is a class or an interface, false otherwise.
     */
    private function isClassOrInterface(?ReflectionNamedType $paramType): bool
    {
        return $paramType && !$paramType->isBuiltin();
    }

    /*
     * Checks if the given abstract class or interface exists.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name).
     *
     * @return bool True if the abstract class or interface exists, false otherwise.
     */
    private function doesClassExist(string $abstract): bool
    {
        return interface_exists($abstract) || class_exists($abstract);
    }

    /*
     * Retrieves the reflection object (ReflectionFunction or ReflectionMethod) for the given callable.
     *
     * @param callable $callable The callable for which to retrieve the reflection object.
     *
     * @return ReflectionFunction|ReflectionMethod The reflection object for the callable.
     */
    private function getCallableReflection(
        callable $callable
    ): ReflectionFunction|ReflectionMethod {
        if (is_array($callable)) {
            return new ReflectionMethod($callable[0], $callable[1]);
        }
        return new ReflectionFunction(Closure::fromCallable($callable));

    }
}
