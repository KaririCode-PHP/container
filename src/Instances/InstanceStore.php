<?php

namespace KaririCode\Container\Instances;

use KaririCode\Container\Contracts\InstanceStore as InstanceStoreContract;

final class InstanceStore implements InstanceStoreContract
{
    /** @var array<string, object> */
    private array $instances = [];

    /** @var array<string, string> */
    private array $aliases = [];

    public function instance(string $abstract, object $instance): void
    {
        $this->instances[$abstract] = $instance;
    }

    public function alias(string $abstract, string $alias): void
    {
        $this->aliases[$alias] = $abstract;
    }

    public function getInstance(string $abstract): ?object
    {
        return $this->instances[$abstract] ?? null;
    }

    public function getAlias(string $alias): ?string
    {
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
