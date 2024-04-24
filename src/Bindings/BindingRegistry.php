<?php

namespace KaririCode\Container\Bindings;

use KaririCode\Container\Contracts\BindingRegistry as BindingRegistryContract;
use KaririCode\Container\Exceptions\BindingResolutionException;

class BindingRegistry implements BindingRegistryContract
{
    private array $bindings = [];
    private array $singletons = [];

    public function bind(string $abstract, string|callable|null $concrete = null, array $parameters = []): void
    {
        if (empty($abstract)) {
            throw BindingResolutionException::invalidAbstract($abstract);
        }

        $concrete = $concrete ?? $abstract;

        if (is_callable($concrete)) {
            if (is_object($concrete) && method_exists($concrete, '__invoke') === false) {
                throw BindingResolutionException::nonInstantiable($abstract);
            }
        }

        $this->bindings[$abstract] = compact('concrete', 'parameters');
    }

    public function singleton(string $abstract, string|callable|null $concrete = null): void
    {
        if (empty($abstract)) {
            throw BindingResolutionException::invalidAbstract($abstract);
        }

        $this->bind($abstract, $concrete);
        $this->singletons[$abstract] = $concrete;
    }

    public function getBinding(string $abstract): ?array
    {
        if (empty($abstract)) {
            throw BindingResolutionException::invalidAbstract($abstract);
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
