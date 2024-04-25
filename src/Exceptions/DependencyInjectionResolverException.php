<?php

namespace KaririCode\Container\Exceptions;

use Exception;
use ReflectionException;

final class DependencyInjectionResolverException extends Exception
{
    public static function classDoesNotExist(string $class): self
    {
        return new self("The class [{$class}] does not exist.");
    }

    public static function reflectionError(string $target, ReflectionException $previous): self
    {
        return new self("Error resolving the target [{$target}]: {$previous->getMessage()}", 0, $previous);
    }

    public static function invalidParameter(string $parameter, string $context): self
    {
        return new self("The parameter [{$parameter}] is invalid in the context of {$context}.");
    }
}
