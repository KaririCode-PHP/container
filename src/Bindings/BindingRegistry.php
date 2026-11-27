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
use KaririCode\Container\Helpers\BindingValidationTrait;

/**
 * Class BindingRegistry
 *
 * The BindingRegistry class is responsible for managing the bindings between abstractions
 * and concrete implementations or callables in the dependency injection container.
 */
final class BindingRegistry implements BindingRegistryContract
{
    use BindingValidationTrait;

    /** @var array<string, array{concrete: string|(callable(mixed...): mixed)|null, parameters: array<string, mixed>}> */
    private array $bindings = [];

    /** @var array<string, string|(callable(mixed...): mixed)|null> */
    private array $singletons = [];

    /**
     * @param string|(callable(mixed...): mixed)|null $concrete
     * @param array<string, mixed> $parameters
     */
    #[\Override]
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

    /**
     * @param string|(callable(mixed...): mixed)|null $concrete
     */
    #[\Override]
    public function singleton(string $abstract, string|callable|null $concrete = null): void
    {
        if (empty($abstract)) {
            throw BindingRegistryException::invalidAbstract($abstract);
        }

        $this->bind($abstract, $concrete);
        $this->singletons[$abstract] = $concrete;
    }

    /**
     * @return array{concrete: string|(callable(mixed...): mixed)|null, parameters: array<string, mixed>}|null
     */
    #[\Override]
    public function getBinding(string $abstract): ?array
    {
        if (empty($abstract)) {
            throw BindingRegistryException::invalidAbstract($abstract);
        }

        return $this->bindings[$abstract] ?? null;
    }

    #[\Override]
    public function getSingleton(string $abstract): ?string
    {
        if (empty($abstract)) {
            throw BindingRegistryException::invalidAbstract($abstract);
        }

        if (! \array_key_exists($abstract, $this->singletons)) {
            return null;
        }

        // The concrete class name, or the abstract itself for a singleton bound
        // to a factory or to nothing: a closure broke the ?string return type,
        // and null read as "not a singleton".
        $concrete = $this->singletons[$abstract];

        return \is_string($concrete) ? $concrete : $abstract;
    }

    /**
     * @return array<string, array{concrete: string|(callable(mixed...): mixed)|null, parameters: array<string, mixed>}>
     */
    #[\Override]
    public function getBindings(): array
    {
        return $this->bindings;
    }

    /**
     * @return array<string, string|(callable(mixed...): mixed)|null>
     */
    #[\Override]
    public function getSingletons(): array
    {
        return $this->singletons;
    }
}
