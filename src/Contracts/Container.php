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

namespace KaririCode\Container\Contracts;

/**
 * Interface Container
 *
 * The Container interface defines the contract for the dependency injection container,
 * providing methods for binding abstractions, resolving dependencies, and managing decorators and aliases.
 *
 * @api
 */
interface Container
{
    /**
     * Binds an abstract to a concrete implementation or a callable.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name).
     * @param string|(callable(mixed...): mixed)|null $concrete The concrete implementation or a callable that returns the instance.
     * @param array<string, mixed> $parameters An array of parameters to pass to the concrete implementation's constructor.
     */
    public function bind(string $abstract, string|callable|null $concrete = null, array $parameters = []): void;

    /**
     * Binds an abstract to a concrete implementation or a callable as a singleton.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name).
     * @param string|(callable(mixed...): mixed)|null $concrete The concrete implementation or a callable that returns the instance.
     */
    public function singleton(string $abstract, string|callable|null $concrete = null): void;

    /**
     * Resolves the dependency for the given abstract and returns the instance.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name) or a callable.
     * @param array<string, mixed> $parameters An array of parameters to pass to the concrete implementation's constructor.
     *
     * @return object The resolved instance.
     */
    public function make(string $abstract, array $parameters = []): object;

    /**
     * Calls a callable with the resolved dependencies.
     *
     * @param callable(mixed...): mixed $callable The callable to be invoked.
     * @param array<string, mixed> $parameters An array of parameters to pass to the callable.
     *
     * @return mixed The return value of the callable.
     */
    public function call(callable $callable, array $parameters = []): mixed;

    /**
     * Registers a decorator for the given abstract.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name).
     * @param Decorator|string $decorator The decorator instance or the class name of the decorator.
     */
    public function decorate(string $abstract, Decorator|string $decorator): void;

    /**
     * Registers an alias for the given abstract.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name).
     * @param string $alias The alias to be registered for the abstract.
     */
    public function alias(string $abstract, string $alias): void;
}
