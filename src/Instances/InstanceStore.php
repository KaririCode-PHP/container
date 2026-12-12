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

namespace KaririCode\Container\Instances;

use KaririCode\Container\Contracts\InstanceStore as InstanceStoreContract;
use KaririCode\Container\Exceptions\InstanceStoreException;

/**
 * Class InstanceStore
 *
 * The InstanceStore class is responsible for storing and retrieving instances in the dependency injection container.
 * It also manages aliases for abstracts.
 *
 * @api
 */
final class InstanceStore implements InstanceStoreContract
{
    /** @var array<string, object> */
    private array $instances = [];

    /** @var array<string, string> */
    private array $aliases = [];

    #[\Override]
    public function instance(string $abstract, object $instance): void
    {
        if (empty($abstract)) {
            throw InstanceStoreException::invalidAbstract($abstract);
        }

        if (isset($this->instances[$abstract])) {
            throw InstanceStoreException::instanceAlreadyExists($abstract);
        }

        $this->instances[$abstract] = $instance;
    }

    /**
     * Registers an alias for the given abstract.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name).
     * @param string $alias The alias to be registered for the abstract.
     *
     * @throws InstanceStoreException If the abstract or alias is empty, or if the alias already exists.
     */
    #[\Override]
    public function alias(string $abstract, string $alias): void
    {
        if (empty($abstract) || empty($alias)) {
            throw InstanceStoreException::invalidAbstract($abstract);
        }

        if (isset($this->aliases[$alias])) {
            throw InstanceStoreException::aliasAlreadyExists($alias);
        }

        $this->aliases[$alias] = $abstract;
    }

    /**
     * Retrieves the instance for the given abstract.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name).
     *
     *  @return object|null The instance, or null if no instance exists for the abstract.
     *
     * @throws InstanceStoreException If the abstract is empty.
     */
    #[\Override]
    public function getInstance(string $abstract): ?object
    {
        if (empty($abstract)) {
            throw InstanceStoreException::invalidAbstract($abstract);
        }

        return $this->instances[$abstract] ?? null;
    }

    /**
     * Retrieves the abstract for the given alias.
     *
     * @param string $alias The alias for which to retrieve the abstract.
     *
     * @return string|null The abstract, or null if no alias exists.
     *
     * @throws InstanceStoreException If the alias is empty.
     */
    #[\Override]
    public function getAlias(string $alias): ?string
    {
        if (empty($alias)) {
            throw InstanceStoreException::invalidAlias($alias);
        }

        return $this->aliases[$alias] ?? null;
    }

    /**
     * @return array<string, object>
     */
    #[\Override]
    public function getInstances(): array
    {
        return $this->instances;
    }

    /**
     * @return array<string, string>
     */
    #[\Override]
    public function getAliases(): array
    {
        return $this->aliases;
    }
}
