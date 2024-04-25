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

namespace KaririCode\Container\Bindings;

use KaririCode\Container\Contracts\BindingRegistry as BindingRegistryContract;
use KaririCode\Container\Exceptions\BindingRegistryException;

/*
 * Class BindingRegistry
 *
 * The BindingRegistry class is responsible for managing the bindings between abstractions
 * and concrete implementations or callables in the dependency injection container.
 */
final class BindingRegistry implements BindingRegistryContract
{
    /*
     * @var array An associative array of abstracts and their binding definitions.
     */
    private array $bindings = [];

    /*
     * @var array An associative array of abstracts and their binding definitions for singletons.
     */
    private array $singletons = [];

    /*
     * Binds an abstract to a concrete implementation or a callable.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name).
     * @param string|callable|null $concrete The concrete implementation or a callable that returns the instance.
     * @param array $parameters An array of parameters to pass to the concrete implementation's constructor.
     *
     * @throws BindingRegistryException If the abstract is empty or the concrete is not instantiable.
     */
    public function bind(string $abstract, string|callable|null $concrete = null, array $parameters = []): void
    {
        if (empty($abstract)) {
            throw BindingRegistryException::invalidAbstract($abstract);
        }

        $concrete = $concrete ?? $abstract;

        if (is_callable($concrete)) {
            if (is_object($concrete) && method_exists($concrete, '__invoke') === false) {
                throw BindingRegistryException::nonInstantiable($abstract);
            }
        }

        $this->bindings[$abstract] = compact('concrete', 'parameters');
    }

    /*
     * Binds an abstract to a concrete implementation or a callable as a singleton.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name).
     * @param string|callable|null $concrete The concrete implementation or a callable that returns the instance.
     *
     * @throws BindingRegistryException If the abstract is empty.
     */
    public function singleton(string $abstract, string|callable|null $concrete = null): void
    {
        if (empty($abstract)) {
            throw BindingRegistryException::invalidAbstract($abstract);
        }

        $this->bind($abstract, $concrete);
        $this->singletons[$abstract] = $concrete;
    }

    /*
     * Retrieves the binding definition for the given abstract.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name).
     * @return array|null The binding definition, or null if the abstract is not bound.
     * @throws BindingRegistryException If the abstract is empty.
     */
    public function getBinding(string $abstract): ?array
    {
        if (empty($abstract)) {
            throw BindingRegistryException::invalidAbstract($abstract);
        }

        return $this->bindings[$abstract] ?? null;
    }

    /*
     * Retrieves all registered bindings.
     *
     * @return array An associative array of abstracts and their binding definitions.
     */
    public function getBindings(): array
    {
        return $this->bindings;
    }

    /*
     * Retrieves all registered singletons.
     *
     * @return array An associative array of abstracts and their binding definitions for singletons.
     */
    public function getSingletons(): array
    {
        return $this->singletons;
    }
}
