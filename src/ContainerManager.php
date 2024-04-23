<?php

namespace KaririCode\Container;

use KaririCode\Container\Contracts\Container;
use KaririCode\Container\Contracts\ContainerBinding;
use KaririCode\Container\Contracts\ContainerInstance;
use KaririCode\Container\Contracts\ContainerResolution;
use KaririCode\Container\Contracts\Decorator;

/**
 * The primary container manager that orchestrates bindings, instances, and resolution.
 */
final class ContainerManager implements Container
{
    /**
     * Create a new ContainerManager instance.
     */
    public function __construct(
        private ContainerInstance $instanceManager,
        private ContainerResolution $resolutionManager,
        private ContainerBinding $bindingManager,
    ) {

    }

    /**
     * Register a new binding with the container.
     *
     * @param string $abstract The abstract type to bind.
     * @param string|callable|null $concrete The concrete implementation.
     * @param array $parameters Optional parameters for the binding.
     */
    public function bind(
        string $abstract,
        string|callable|null $concrete = null,
        array $parameters = []
    ): void {
        $this->bindingManager->bind($abstract, $concrete, $parameters);
    }


    public function getBindings(): array
    {
        return $this->bindingManager->getBindings();
    }

    /**
     * Register a shared instance with the container.
     *
     * @param string $abstract The abstract type for the instance.
     * @param object $instance The shared instance.
     */
    public function instance(string $abstract, object $instance): void
    {
        $this->instanceManager->instance($abstract, $instance);
    }

    /**
     * Register a singleton binding with the container.
     *
     * @param string $abstract The abstract type for the singleton.
     * @param string|callable|null $concrete The concrete implementation.
     */
    public function singleton(
        string $abstract,
        string|callable|null $concrete = null
    ): void {
        $this->bindingManager->singleton($abstract, $concrete);
        $this->instanceManager->instance($abstract, $this->resolutionManager->make($abstract));
    }

    /**
     * Resolve a component instance from the container.
     *
     * @param string|callable $abstract The abstract type to resolve.
     * @param array $parameters Optional parameters for resolution.
     * @return object The resolved instance.
     */
    public function make(string|callable $abstract, array $parameters = []): object
    {
        return $this->resolutionManager->make($abstract, $parameters);
    }

    /**
     * Call a callable with resolved dependencies.
     *
     * @param callable $callable The callable to execute.
     * @param array $parameters Optional parameters for the callable.
     * @return mixed The result of the callable.
     */
    public function call(callable $callable, array $parameters = []): mixed
    {
        return $this->resolutionManager->call($callable, $parameters);
    }

    /**
     * Extend a bound abstract in the container.
     *
     * @param string $abstract The abstract type to extend.
     * @param callable $closure The extension closure.
     */
    public function extend(string $abstract, callable $closure): void
    {
        $this->resolutionManager->extend($abstract, $closure);
    }

    /**
     * Register an alias for an abstract type.
     *
     * @param string $abstract The original abstract type.
     * @param string $alias The alias to register.
     */
    public function alias(string $abstract, string $alias): void
    {
        $this->instanceManager->alias($abstract, $alias);
    }

    /**
     * Register a decorator for a specific abstract type.
     *
     * This method allows you to add additional behavior to a specific type
     * in the container, enabling cross-cutting concerns or enhancements
     * without modifying the original class.
     *
     * @param string $abstract The abstract type for which the decorator is registered.
     * @param string|Decorator $decorator The decorator or closure to be applied.
     */
    public function decorate(string $abstract, string|Decorator $decorator): void
    {
        $this->resolutionManager->decorate($abstract, $decorator);
    }
}
