<?php

namespace KaririCode\Container;

use KaririCode\Container\Contracts\Container as ContainerContract;
use KaririCode\Container\Contracts\Decorator;
use KaririCode\Container\Contracts\InstanceStore;
use KaririCode\Container\Contracts\BindingRegistry;
use KaririCode\Container\Contracts\DependencyInjectionResolver;

final class Container implements ContainerContract
{
    public readonly InstanceStore $instanceStore;
    public readonly BindingRegistry $binding;

    public function __construct(
        private DependencyInjectionResolver $dependencyInjectionResolver
    ) {
        $this->instanceStore = $dependencyInjectionResolver->getInstanceStore();
        $this->binding = $dependencyInjectionResolver->getBindingRegistry();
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
            $this->dependencyInjectionResolver->make($abstract)
        );
    }

    public function make(
        string|callable $abstract,
        array $parameters = []
    ): object {
        return $this->dependencyInjectionResolver->make($abstract, $parameters);
    }

    public function call(
        callable $callable,
        array $parameters = []
    ): mixed {
        return $this->dependencyInjectionResolver->call($callable, $parameters);
    }

    public function decorate(
        string $abstract,
        Decorator|string $decorator
    ): void {
        $this->dependencyInjectionResolver->getDecoratorRegistry()->registerDecorator(
            $abstract,
            $decorator
        );
    }

    public function alias(string $abstract, string $alias): void
    {
        $this->instanceStore->alias($abstract, $alias);
    }
}
