<?php

namespace KaririCode\Container\Bindings;

use KaririCode\Container\Contracts\Binding;
use KaririCode\Container\Exceptions\BindingResolutionException;

class BindingManager implements Binding
{
    /** @var array<string, array{concrete: string|callable|null, parameters: array}> */
    private array $bindings = [];

    /** @var array<string, string|callable|null> */
    private array $singletons = [];

    public function bind(string $abstract, string|callable|null $concrete = null, array $parameters = []): void
    {
        if (empty($abstract)) {
            throw BindingResolutionException::invalidAbstract($abstract);
        }

        if (is_null($concrete)) {
            $concrete = $abstract;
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
