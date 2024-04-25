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
    private array $bindings = [];
    private array $singletons = [];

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

    public function singleton(string $abstract, string|callable|null $concrete = null): void
    {
        if (empty($abstract)) {
            throw BindingRegistryException::invalidAbstract($abstract);
        }

        $this->bind($abstract, $concrete);
        $this->singletons[$abstract] = $concrete;
    }

    public function getBinding(string $abstract): ?array
    {
        if (empty($abstract)) {
            throw BindingRegistryException::invalidAbstract($abstract);
        }

        return $this->bindings[$abstract] ?? null;
    }

    public function getBindings(): array
    {
        return $this->bindings;
    }

    public function getSingletons(): array
    {
        return $this->singletons;
    }
}
