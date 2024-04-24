<?php

namespace KaririCode\Container;

use KaririCode\Container\Contracts\Container as ContainerContract;
use KaririCode\Container\Contracts\Decorator;
use KaririCode\Container\Contracts\InstanceStore;
use KaririCode\Container\Contracts\BindingRegistry;
use KaririCode\Container\Contracts\DecoratorRegistry;
use KaririCode\Container\Contracts\DependencyResolver;

final class Container implements ContainerContract
{
    public function __construct(
        private InstanceStore $instanceStore,
        private BindingRegistry $bindingRegistry,
        private DecoratorRegistry $decoratorRegistry,
        private DependencyResolver $dependencyResolver
    ) {
    }

    public function bind(string $abstract, string|callable|null $concrete = null, array $parameters = []): void
    {
        $this->bindingRegistry->bind($abstract, $concrete, $parameters);
    }

    public function singleton(string $abstract, string|callable|null $concrete = null): void
    {
        $this->bindingRegistry->singleton($abstract, $concrete);
        $this->instanceStore->instance($abstract, $this->dependencyResolver->make($abstract));
    }

    public function make(string|callable $abstract, array $parameters = []): object
    {
        return $this->dependencyResolver->make($abstract, $parameters);
    }

    public function call(callable $callable, array $parameters = []): mixed
    {
        return $this->dependencyResolver->call($callable, $parameters);
    }

    public function decorate(string $abstract, string|Decorator $decorator): void
    {
        $this->decoratorRegistry->registerDecorator($abstract, $decorator);
    }

    public function alias(string $abstract, string $alias): void
    {
        $this->instanceStore->alias($abstract, $alias);
    }

    public function getBindingRegistry(): BindingRegistry
    {
        return $this->bindingRegistry;
    }

    public function getInstanceStore(): InstanceStore
    {
        return $this->instanceStore;
    }

    public function getDecoratorRegistry(): DecoratorRegistry
    {
        return $this->decoratorRegistry;
    }

    public function getDependencyResolver(): DependencyResolver
    {
        return $this->dependencyResolver;
    }
}
