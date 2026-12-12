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

/**
 * Class BindingRegistryException
 *
 * The BindingRegistryException class represents exceptions that occur during the registration
 * or retrieval of bindings in the dependency injection container.
 *
 * @api
 */
final class BindingRegistryException extends Exception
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
     * Creates a new BindingRegistryException instance with a message indicating a non-instantiable target.
     *
     * @param string $target The non-instantiable target.
     *
     * @return self
     */
    public static function nonInstantiable(string $target): self
    {
        return new self("The target [{$target}] cannot be instantiated.");
    }

    public static function invalidCallable(): self
    {
        return new self("Invalid callable type");
    }

    public static function unresolvableType(string $type): self
    {
        return new self("Cannot resolve or instantiate class/interface: " . $type);
    }
}
