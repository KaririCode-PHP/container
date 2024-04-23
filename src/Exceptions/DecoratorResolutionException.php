<?php

namespace KaririCode\Container\Exceptions;

use Exception;
use KaririCode\Container\Contracts\Decorator;

final class DecoratorResolutionException extends Exception
{
    /**
     * Create a new DecoratorResolutionException for an invalid decorator.
     *
     * @param DecoratorInterface|string $decorator The invalid decorator instance or class name.
     * @param string $abstract The abstract type for which the decorator was registered.
     * @return static
     */
    public static function invalidDecorator(Decorator|string $decorator, string $abstract): self
    {
        $decoratorClass = is_object($decorator) ? get_class($decorator) : $decorator;
        return new self("Invalid decorator [$decoratorClass] for type [$abstract]");
    }
}
