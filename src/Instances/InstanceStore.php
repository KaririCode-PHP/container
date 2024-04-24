<?php

namespace KaririCode\Container\Instances;

use KaririCode\Container\Contracts\InstanceStore as InstanceStoreContract;
use KaririCode\Container\Exceptions\BindingResolutionException;

final class InstanceStore implements InstanceStoreContract
{
    private array $instances = [];
    private array $aliases = [];

    public function instance(string $abstract, object $instance): void
    {
        if (empty($abstract)) {
            throw BindingResolutionException::invalidAbstract($abstract);
        }

        if (isset($this->instances[$abstract])) {
            throw BindingResolutionException::invalidAbstract("Instance [{$abstract}] already exists.");
        }

        $this->instances[$abstract] = $instance;
    }

    public function alias(string $abstract, string $alias): void
    {
        if (empty($abstract) || empty($alias)) {
            throw BindingResolutionException::invalidAbstract("Invalid alias or abstract.");
        }

        $this->aliases[$alias] = $abstract;
    }

    public function getInstance(string $abstract): ?object
    {
        if (empty($abstract)) {
            throw BindingResolutionException::invalidAbstract("Invalid abstract.");
        }

        return $this->instances[$abstract] ?? null;
    }

    public function getAlias(string $alias): ?string
    {
        if (empty($alias)) {
            throw BindingResolutionException::invalidAbstract("Invalid alias.");
        }

        return $this->aliases[$alias] ?? null;
    }

    public function getInstances(): array
    {
        return $this->instances;
    }

    public function getAliases(): array
    {
        return $this->aliases;
    }
}
