<?php

namespace KaririCode\Container;

use KaririCode\Container\Contracts\ContainerInstance;

/**
 * Manages container instances and aliases.
 */
class InstanceManager implements ContainerInstance
{
    /**
     * The container's shared instances.
     *
     * @var array
     */
    protected array $instances = [];

    /**
     * The container's alias mappings.
     *
     * @var array
     */
    protected array $aliases = [];

    /**
     * Register an instance with the container.
     *
     * @param string $abstract
     * @param object $instance
     */
    public function instance(string $abstract, object $instance): void
    {
        $this->instances[$abstract] = $instance;
    }

    /**
     * Register an alias for an abstract.
     *
     * @param string $abstract
     * @param string $alias
     */
    public function alias(string $abstract, string $alias): void
    {
        $this->aliases[$alias] = $abstract;
    }

    /**
     * Get an instance from the container by abstract.
     *
     * @param string $abstract
     * @return object|null
     */
    public function getInstance(string $abstract): ?object
    {
        return $this->instances[$abstract] ?? null;
    }

    /**
     * Get the original abstract for a given alias.
     *
     * @param string $alias
     * @return string|null
     */
    public function getAlias(string $alias): ?string
    {
        return $this->aliases[$alias] ?? null;
    }

    /**
     * Retrieve all shared instances.
     *
     * @return array
     */
    public function getInstances(): array
    {
        return $this->instances;
    }

    /**
     * Retrieve all alias mappings.
     *
     * @return array
     */
    public function getAliases(): array
    {
        return $this->aliases;
    }
}
