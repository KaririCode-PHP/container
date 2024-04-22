<?php

namespace KaririCode\Container\Exceptions;

use Exception;

final class DecoratorResolutionException extends Exception
{
    /**
     * Create a new exception instance when a class is not found.
     *
     * @param string $className
     * @return static
     */
    public static function classNotFound(string $className): self
    {
        return new static("Class [{$className}] not found.");
    }

    /**
     * Create a new exception instance when a value is not a decorator.
     *
     * @param string $decorator
     * @return static
     */
    public static function notADecorator(string $decorator): self
    {
        return new static("Value [{$decorator}] is not a decorator.");
    }
}
