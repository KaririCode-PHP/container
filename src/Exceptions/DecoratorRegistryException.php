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
use KaririCode\Container\Contracts\Decorator;

/**
 * Class DecoratorRegistryException
 *
 * The DecoratorRegistryException class represents exceptions that occur during the registration
 * or application of decorators in the dependency injection container.
 *
 * @api
 */
final class DecoratorRegistryException extends Exception
{
    /**
     * Creates a new BindingRegistryException instance with a message indicating an invalid abstract.
     *
     * @param string $abstract The invalid abstract identifier.
     *
     * @return self
     */
    public static function invalidAbstract(string $abstract): self
    {
        return new self("Invalid abstract name: '{$abstract}'.");
    }

    /**
     * Creates a new DecoratorRegistryException instance with a message indicating an invalid decorator.
     *
     * @param string|Decorator $decorator The invalid decorator, or its class name.
     * @param string $abstract The abstract identifier for which the decorator is invalid.
     * @return self
     */
    public static function invalidDecorator(string|Decorator $decorator, string $abstract): self
    {
        $decoratorClass = \is_object($decorator) ? \get_class($decorator) : $decorator;

        return new self("Invalid decorator [$decoratorClass] for type [$abstract]");
    }

    /**
     * Creates a new DecoratorRegistryException instance with a message indicating a non-existent class.
     *
     * @param string $class The non-existent class name.
     *
     * @return self
     */
    public static function classDoesNotExist(string $class): self
    {
        return new self("The class [{$class}] does not exist.");
    }
}
