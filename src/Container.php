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

namespace KaririCode\Container;

use KaririCode\Container\Contracts\BindingRegistry;
use KaririCode\Container\Contracts\Container as ContainerContract;
use KaririCode\Container\Contracts\Decorator;
use KaririCode\Container\Contracts\DependencyInjectionResolver;
use KaririCode\Container\Contracts\InstanceStore;

/**
 * Class Container
 *
 * The Container class is the main entry point for the dependency injection container.
 * It provides methods for binding abstractions, resolving dependencies, and managing decorators and aliases.
 */
final class Container implements ContainerContract
{
    public readonly InstanceStore $instanceStore;
    public readonly BindingRegistry $binding;

    /**
     * Container constructor.
     *
     * @param DependencyInjectionResolver $dependencyInjectionResolver The dependency resolver instance.
     */
    public function __construct(
        private DependencyInjectionResolver $dependencyInjectionResolver,
    ) {
        $this->instanceStore = $dependencyInjectionResolver->getInstanceStore();
        $this->binding = $dependencyInjectionResolver->getBindingRegistry();
    }

    /**
     * Binds an abstract to a concrete implementation or a callable.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name).
     * @param string|(callable(mixed...): mixed)|null $concrete The concrete implementation or a callable that returns the instance.
     * @param array<string, mixed> $parameters An array of parameters to pass to the concrete implementation's constructor.
     */
    #[\Override]
    public function bind(
        string $abstract,
        string|callable|null $concrete = null,
        array $parameters = [],
    ): void {
        $this->binding->bind(
            $abstract,
            $concrete,
            $parameters,
        );
    }

    /**
     * Binds an abstract to a concrete implementation or a callable as a singleton.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name).
     * @param string|(callable(mixed...): mixed)|null $concrete The concrete implementation or a callable that returns the instance.
     */
    #[\Override]
    public function singleton(
        string $abstract,
        string|callable|null $concrete = null,
    ): void {
        $this->binding->singleton($abstract, $concrete);

        // Built now, as before; make() keeps the singleton in the instance
        // store, so storing it here as well failed with "already exists".
        $this->dependencyInjectionResolver->make($abstract);
    }

    /**
     * Resolves the dependency for the given abstract and returns the instance.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name).
     * @param array<string, mixed> $parameters An array of parameters to pass to the concrete implementation's constructor.
     * @return object The resolved instance.
     */
    #[\Override]
    public function make(string $abstract, array $parameters = []): object
    {
        return $this->dependencyInjectionResolver->make($abstract, $parameters);
    }

    /**
     * Calls a callable with the resolved dependencies.
     *
     * @param callable(mixed...): mixed $callable The callable to be invoked.
     * @param array<string, mixed> $parameters An array of parameters to pass to the callable.
     * @return mixed The return value of the callable.
     */
    #[\Override]
    public function call(callable $callable, array $parameters = []): mixed
    {
        return $this->dependencyInjectionResolver->call($callable, $parameters);
    }

    /**
     * Registers a decorator for the given abstract.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name).
     * @param Decorator|string $decorator The decorator instance or the class name of the decorator.
     */
    #[\Override]
    public function decorate(string $abstract, string|Decorator $decorator): void
    {
        $this->dependencyInjectionResolver->getDecoratorRegistry()->registerDecorator(
            $abstract,
            $decorator,
        );
    }

    /**
     * Registers an alias for the given abstract.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name).
     * @param string $alias The alias to be registered for the abstract.
     */
    #[\Override]
    public function alias(string $abstract, string $alias): void
    {
        $this->instanceStore->alias($abstract, $alias);
    }
}
