<?php

namespace KaririCode\Container;

use KaririCode\Container\Contracts\Container as ContainerContract;
use KaririCode\Container\Contracts\Decorator;
use KaririCode\Container\Contracts\InstanceStore;
use KaririCode\Container\Contracts\BindingRegistry;
use KaririCode\Container\Contracts\DependencyResolver;

final class Container implements ContainerContract
{
    public readonly InstanceStore $instanceStore;
    public readonly BindingRegistry $binding;

    public function __construct(
        private DependencyResolver $dependencyResolver
    ) {
        $this->instanceStore = $dependencyResolver->getInstanceStore();
        $this->binding = $dependencyResolver->getBindingRegistry();
    }

    public function bind(
        string $abstract,
        string|callable|null $concrete = null,
        array $parameters = []
    ): void {
        $this->binding->bind(
            $abstract,
            $concrete,
            $parameters
        );
    }

    public function singleton(
        string $abstract,
        string|callable|null $concrete = null
    ): void {
        $this->binding->singleton($abstract, $concrete);
        $this->instanceStore->instance(
            $abstract,
            $this->dependencyResolver->make($abstract)
        );
    }

    public function make(
        string|callable $abstract,
        array $parameters = []
    ): object {
        return $this->dependencyResolver->make($abstract, $parameters);
    }

    public function call(
        callable $callable,
        array $parameters = []
    ): mixed {
        return $this->dependencyResolver->call($callable, $parameters);
    }

    public function decorate(
        string $abstract,
        Decorator|string $decorator
    ): void {
        $this->dependencyResolver->getDecoratorRegistry()->registerDecorator(
            $abstract,
            $decorator
        );
    }

    public function alias(string $abstract, string $alias): void
    {
        $this->instanceStore->alias($abstract, $alias);
    }
}
