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

        $this->ensureAbstractIsValid($abstract);
        $this->ensureConcreteIsInstantiable($concrete);

        $this->bindings[$abstract] = compact('concrete', 'parameters');
    }

    private function ensureAbstractIsValid(string $abstract): void
    {
        if (empty($abstract)) {
            throw BindingRegistryException::invalidAbstract($abstract);
        }
    }

    private function ensureConcreteIsInstantiable(string|callable|null $concrete): void
    {
        if (is_null($concrete)) {
            return;
        }

        if (is_string($concrete) && !class_exists($concrete) && !interface_exists($concrete)) {
            throw BindingRegistryException::nonInstantiable($concrete);
        }

        if (is_callable($concrete) && is_object($concrete) && !method_exists($concrete, '__invoke')) {
            throw BindingRegistryException::nonInstantiable($concrete);
        }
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

    public function getSingleton(string $abstract): ?string
    {
        if (empty($abstract)) {
            throw BindingRegistryException::invalidAbstract($abstract);
        }

        return $this->singletons[$abstract] ?? null;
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
