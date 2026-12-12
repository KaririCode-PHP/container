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

namespace KaririCode\Container\Exceptions;

use Exception;
use ReflectionException;

/**
 * Class DependencyResolverException
 *
 * The DependencyResolverException class represents exceptions that occur during the resolution
 * of dependencies in the dependency injection container.
 *
 * @api
 */
final class DependencyInjectionResolverException extends Exception
{
    /**
     * @param callable(mixed...): mixed $callable
     */
    public static function invalidCallableStructure(string $context, callable $callable): self
    {
        $callableDescription = \is_array($callable) ? json_encode($callable) : \gettype($callable);

        return new self("Invalid callable structure in $context. Given callable: $callableDescription");
    }

    /**
     * Creates a new DependencyResolverException instance with a message indicating a non-existent class.
     *
     * @param string $class The non-existent class name.
     *
     * @return self
     */
    public static function classDoesNotExist(string $class): self
    {
        return new self("The class [{$class}] does not exist.");
    }

    /**
     * Creates a new DependencyResolverException instance with a message indicating a reflection error.
     *
     * @param string $target The target for which the reflection error occurred.
     * @param ReflectionException $previous The previous ReflectionException instance.
     *
     * @return self
     */
    public static function reflectionError(string $target, ReflectionException $previous): self
    {
        return new self("Error resolving the target [{$target}]: {$previous->getMessage()}", 0, $previous);
    }

    /**
     * Creates a new DependencyResolverException instance with a message indicating an invalid parameter.
     *
     * @param string $parameter The invalid parameter name.
     * @param string $context The context in which the parameter is invalid.
     *
     * @return self
     */
    public static function invalidParameter(string $parameter, string $context): self
    {
        return new self("The parameter [{$parameter}] is invalid in the context of {$context}.");
    }

    /**
     * A factory bound to an abstract returned something other than an object.
     */
    public static function factoryReturnedNoObject(string $abstract, string $returnedType): self
    {
        return new self("The factory bound to [{$abstract}] returned {$returnedType}, not an object.");
    }

    /**
     * An abstract needs itself, directly or through other dependencies.
     *
     * @param non-empty-list<string> $chain The abstracts in the order they were requested, ending with the repeated one.
     */
    public static function circularDependency(array $chain): self
    {
        return new self('Circular dependency: ' . implode(' -> ', $chain) . '.');
    }
}
