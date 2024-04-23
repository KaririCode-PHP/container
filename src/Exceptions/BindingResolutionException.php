<?php

namespace KaririCode\Container\Exceptions;

use Exception;
use ReflectionException;

final class BindingResolutionException extends Exception
{
    /**
     * Create an exception for an invalid abstract.
     *
     * @param string $abstract
     * @return static
     */
    public static function invalidAbstract(string $abstract): self
    {
        return new self("Invalid abstract '{$abstract}' provided.");
    }

    /**
     * Create a new exception instance for an unresolvable dependency.
     *
     * @param string $dependency
     * @param string $className
     * @return static
     */
    public static function unresolvableDependency(string $dependency, string $className): self
    {
        return new static("Unresolvable dependency [{$dependency}] in class {$className}");
    }

    /**
     * Create a new exception instance for a non-instantiable target.
     *
     * @param string $target
     * @return static
     */
    public static function nonInstantiable(string $target): self
    {
        return new static("Target [{$target}] is not instantiable.");
    }

    /**
     * Create a new exception instance for a reflection error.
     *
     * @param string $target
     * @param ReflectionException $previous
     * @return static
     */
    public static function reflectionError(string $target, ReflectionException $previous): self
    {
        return new static("Error resolving target [{$target}]: {$previous->getMessage()}", 0, $previous);
    }

    /**
     * Create a new exception instance for a callable resolution error.
     *
     * @param string $message
     * @param ReflectionException|null $previous
     * @return static
     */
    public static function callableResolutionError(string $message, ReflectionException $previous = null): self
    {
        return new static("Error resolving callable: {$message}", 0, $previous);
    }

    /**
     * Create an exception for invalid parameter resolution.
     *
     * @param string $parameter The name of the parameter that caused the issue.
     * @param string $context The context in which the error occurred (e.g., 'Constructor', 'Callable').
     * @return static
     */
    public static function invalidParameter(string $parameter, string $context): self
    {
        return new self("Invalid parameter [$parameter] in $context resolution.");
    }

    /**
     * Create an exception for invalid class does not exists
     *
     * @param string $class The name of the parameter that caused the issue.
     * @return static
     */
    public static function classDoesNotExists(string $class): self
    {
        return new self("Class [$class] does not exists");
    }
}
