<?php

namespace KaririCode\Container;

use KaririCode\Container\Contracts\ContainerBinding;
use KaririCode\Container\Exceptions\BindingResolutionException;

/**
 * Manages container bindings with failure tolerance.
 */
class BindingManager implements ContainerBinding
{
    /**
     * The container's bindings.
     *
     * @var array
     */
    protected array $bindings = [];

    /**
     * The container's shared instances (singletons).
     *
     * @var array
     */
    protected array $singletons = [];

    /**
     * Register a new binding with the container.
     *
     * @param string $abstract
     * @param string|callable|null $concrete
     * @param array $parameters
     * @throws BindingResolutionException
     */
    public function bind(string $abstract, string|callable|null $concrete = null, array $parameters = []): void
    {
        // Validate abstract to ensure it's a valid binding target
        if (empty($abstract)) {
            throw BindingResolutionException::invalidAbstract($abstract);
        }

        if (is_null($concrete)) {
            $concrete = $abstract;
        }

        $this->bindings[$abstract] = compact('concrete', 'parameters');
    }

    /**
     * Register a new singleton binding with the container.
     *
     * @param string $abstract
     * @param string|callable|null $concrete
     * @throws BindingResolutionException
     */
    public function singleton(string $abstract, string|callable|null $concrete = null): void
    {
        // Ensure the abstract is valid before binding
        if (empty($abstract)) {
            throw BindingResolutionException::invalidAbstract("Abstract cannot be empty.");
        }

        $this->bind($abstract, $concrete);
        $this->singletons[$abstract] = $concrete;
    }

    /**
     * Get a binding from the container.
     *
     * @param string $abstract The abstract type to retrieve the binding for.
     * @return array|null The binding information, or null if the binding doesn't exist.
     */
    public function getBinding(string $abstract): ?array
    {
        return $this->bindings[$abstract] ?? null;
    }


    /**
     * Get the container's current bindings.
     *
     * @return array
     */
    public function getBindings(): array
    {
        return $this->bindings;
    }

    /**
     * Get the container's current singleton bindings.
     *
     * @return array
     */
    public function getSingletons(): array
    {
        return $this->singletons;
    }
}
