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
 * Interface DependencyResolver
 *
 * The DependencyResolver interface defines the contract for resolving dependencies in the dependency injection container.
 */
interface DependencyInjectionResolver
{
    /**
     * Resolves the dependency for the given abstract and returns the instance.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name).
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
     * @return mixed The return value of the callable.
     */
    public function call(callable $callable, array $parameters = []): mixed;

    /**
     * Retrieves the InstanceStore instance.
     *
     * @return InstanceStore The InstanceStore instance.
     */
    public function getInstanceStore(): InstanceStore;

    /**
     * Retrieves the BindingRegistry instance.
     *
     * @return BindingRegistry The BindingRegistry instance.
     */
    public function getBindingRegistry(): BindingRegistry;

    /**
     * Retrieves the DecoratorRegistry instance.
     *
     * @return DecoratorRegistry The DecoratorRegistry instance.
     */
    public function getDecoratorRegistry(): DecoratorRegistry;
}
