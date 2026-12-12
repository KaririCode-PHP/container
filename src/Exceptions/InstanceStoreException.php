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
 * Class InstanceStoreException
 *
 * The InstanceStoreException class represents exceptions that occur during the storage
 * or retrieval of instances in the dependency injection container.
 *
 * @api
 */
final class InstanceStoreException extends Exception
{
    /**
     * Creates a new InstanceStoreException instance with a message indicating an invalid abstract.
     *
     * @param string $abstract The invalid abstract identifier.
     *
     * @return self
     */
    public static function invalidAbstract(string $abstract): self
    {
        return new self("Invalid abstract: {$abstract}");
    }

    /**
     * Creates a new InstanceStoreException instance with a message indicating that an instance already exists.
     *
     * @param string $abstract The abstract identifier for which an instance already exists.
     *
     * @return self
     */
    public static function instanceAlreadyExists(string $abstract): self
    {
        return new self("Instance [{$abstract}] already exists.");
    }

    /**
     * Creates a new InstanceStoreException instance with a message indicating an invalid alias.
     *
     * @param string $alias The invalid alias.
     *
     * @return self
     */
    public static function invalidAlias(string $alias): self
    {
        return new self("Invalid alias: {$alias}");
    }

    /**
     * Creates a new InstanceStoreException instance with a message indicating that an alias already exists.
     *
     * @param string $alias The alias that already exists.
     *
     * @return self
     */
    public static function aliasAlreadyExists(string $alias): self
    {
        return new self("Alias [{$alias}] already exists.");
    }
}
