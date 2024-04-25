<?php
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
use KaririCode\Container\Contracts\Decorator;

/*
 * Class DecoratorRegistryException
 *
 * The DecoratorRegistryException class represents exceptions that occur during the registration
 * or application of decorators in the dependency injection container.
 */
final class DecoratorRegistryException extends Exception
{
    /*
     * Creates a new DecoratorRegistryException instance with a message indicating an invalid decorator.
     *
     * @param Decorator $decorator The invalid decorator instance.
     * @param string $abstract The abstract identifier for which the decorator is invalid.
     * @return self
     */
    public static function invalidDecorator(string|Decorator $decorator, string $abstract): self
    {
        $decoratorClass = is_object($decorator) ? get_class($decorator) : $decorator;
        return new self("Invalid decorator [$decoratorClass] for type [$abstract]");
    }
}
