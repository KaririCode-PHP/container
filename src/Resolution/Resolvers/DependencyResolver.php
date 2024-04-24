<?php

namespace KaririCode\Container\Resolution\Resolvers;

use KaririCode\Container\Bindings\BindingRegistry;
use KaririCode\Container\Contracts\DecoratorRegistry;
use KaririCode\Container\Contracts\DependencyResolver as DependencyResolverContract;
use KaririCode\Container\Contracts\InstanceStore;
use KaririCode\Container\Exceptions\BindingResolutionException;
use ReflectionClass;
use ReflectionException;

class DependencyResolver implements DependencyResolverContract
{
    public function __construct(
        private InstanceStore $instanceStore,
        private BindingRegistry $bindingRegistry,
        private DecoratorRegistry $decoratorRegistry
    ) {
    }

    public function make(string|callable $abstract, array $parameters = []): object
    {
        $abstract = $this->instanceStore->getAlias($abstract) ?? $abstract;

        if ($instance = $this->instanceStore->getInstance($abstract)) {
            return $instance;
        }

        return $this->resolve($abstract, $parameters);
    }

    private function resolve(string|callable $concrete, array $parameters): object
    {
        if (is_callable($concrete)) {
            return $this->resolveCallable($concrete, $parameters);
        }

        try {
            $reflector = new ReflectionClass($concrete);
        } catch (ReflectionException $e) {
            throw BindingResolutionException::reflectionError($concrete, $e);
        }

        if (!$reflector->isInstantiable()) {
            throw BindingResolutionException::nonInstantiable($concrete);
        }

        $constructor = $reflector->getConstructor();
        $constructorParameterResolver = new ConstructorParameterResolver($this->bindingRegistry, $this);
        $dependencies = $constructor ? $constructorParameterResolver->resolveConstructorParameters($constructor->getParameters(), $parameters) : [];

        $object = $constructor ? $reflector->newInstanceArgs($dependencies) : new $concrete();

        return $this->decoratorRegistry->applyDecorators($concrete, $object);
    }

    public function call(callable $callable, array $parameters = []): mixed
    {
        $methodParameterResolver = new MethodParameterResolver($this->bindingRegistry, $this);
        return $methodParameterResolver->resolveCallable($callable, $parameters);
    }

    private function resolveCallable(callable $callable, array $parameters): mixed
    {
        $methodParameterResolver = new MethodParameterResolver($this->bindingRegistry, $this);
        return $methodParameterResolver->resolveCallable($callable, $parameters);
    }

    public function getInstanceStore(): InstanceStore
    {
        return $this->instanceStore;
    }

    public function getBindingRegistry(): BindingRegistry
    {
        return $this->bindingRegistry;
    }

    public function getDecoratorRegistry(): DecoratorRegistry
    {
        return $this->decoratorRegistry;
    }
}
