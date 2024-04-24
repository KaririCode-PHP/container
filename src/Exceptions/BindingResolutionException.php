<?php

namespace KaririCode\Container\Exceptions;

use Exception;
use ReflectionException;

final class BindingResolutionException extends Exception
{
    public static function invalidAbstract(string $abstract): self
    {
        return new self("Invalid abstract '{$abstract}' provided.");
    }

    public static function nonInstantiable(string $target): self
    {
        return new self("Target [{$target}] is not instantiable.");
    }

    public static function classDoesNotExist(string $class): self
    {
        return new self("Class [{$class}] does not exist.");
    }

    public static function invalidCallable(string $callable): self
    {
        return new self("Callable [{$callable}] is invalid.");
    }

    public static function unresolvableDependency(string $dependency, string $className): self
    {
        return new static("Unresolvable dependency [{$dependency}] in class [{$className}]");
    }

    public static function reflectionError(string $target, ReflectionException $previous): self
    {
        return new static("Error resolving target [{$target}]: {$previous->getMessage()}", 0, $previous);
    }

    public static function invalidParameter(string $parameter, string $context): self
    {
        return new self("Invalid parameter [$parameter] in $context resolution.");
    }
}
