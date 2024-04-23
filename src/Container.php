<?php

namespace KaririCode\Container;

use KaririCode\Container\Contracts\Binding;
use KaririCode\Container\Contracts\Container as ContainerContract;
use KaririCode\Container\Contracts\Decorator;
use KaririCode\Container\Contracts\DecoratorManager;
use KaririCode\Container\Contracts\Extension;
use KaririCode\Container\Contracts\Instance;
use KaririCode\Container\Contracts\Resolution;

final class Container implements ContainerContract
{
    public function __construct(
        private Binding $binding,
        private Instance $instance,
        private Extension $extension,
        private DecoratorManager $decorator,
        private Resolution $resolutionManager
    ) {
    }

    public function bind(string $abstract, string|callable|null $concrete = null, array $parameters = []): void
    {
        $this->binding->bind($abstract, $concrete, $parameters);
    }

    public function singleton(string $abstract, string|callable|null $concrete = null): void
    {
        $this->binding->singleton($abstract, $concrete);
        $this->instance->instance($abstract, $this->resolutionManager->make($abstract));
    }

    public function make(string|callable $abstract, array $parameters = []): object
    {
        return $this->resolutionManager->make($abstract, $parameters);
    }

    public function call(callable $callable, array $parameters = []): mixed
    {
        return $this->resolutionManager->call($callable, $parameters);
    }

    public function extend(string $abstract, callable $closure): void
    {
        $this->extension->extend($abstract, $closure);
    }

    public function decorate(string $abstract, string|Decorator $decorator): void
    {
        $this->decorator->registerDecorator($abstract, $decorator);
    }

    public function alias(string $abstract, string $alias): void
    {
        $this->instance->alias($abstract, $alias);
    }

    public function instance(): Instance
    {
        return $this->instance;
    }

    public function binding(): Binding
    {
        return $this->binding;
    }
}
