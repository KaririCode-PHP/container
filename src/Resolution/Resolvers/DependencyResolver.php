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
    private MethodParameterResolver $methodParameterResolver;

    public function __construct(
        private InstanceStore $instanceStore,
        private BindingRegistry $bindingRegistry,
        private DecoratorRegistry $decoratorRegistry
    ) {
        $this->methodParameterResolver = new MethodParameterResolver($this);
    }

    public function make(string $abstract, array $parameters = []): object
    {
        $abstract = $this->instanceStore->getAlias($abstract) ?? $abstract;

        if ($instance = $this->instanceStore->getInstance($abstract)) {
            return $instance;
        }

        $binding = $this->bindingRegistry->getBinding($abstract);

        if ($binding) {
            $concrete = $binding['concrete'];
            $bindingParameters = $binding['parameters'] ?? [];

            $allParameters = array_merge($bindingParameters, $parameters);
            return $this->resolve($concrete, $allParameters);
        }

        return $this->resolve($abstract, $parameters);
    }

    private function resolve(string|callable $concrete, array $parameters): object
    {
        if (is_callable($concrete)) {
            return $this->methodParameterResolver->resolveCallable($concrete, $parameters);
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
        $dependencies = $constructor
            ? (new ConstructorParameterResolver($this->bindingRegistry, $this))->resolveConstructorParameters($constructor->getParameters(), $parameters)
            : [];

        $object = $constructor
            ? $reflector->newInstanceArgs($dependencies)
            : new $concrete();

        return $this->decoratorRegistry->applyDecorators($concrete, $object);
    }

    public function call(callable $callable, array $parameters = []): mixed
    {
        try {
            return $this->methodParameterResolver->resolveCallable($callable, $parameters);
        } catch (ReflectionException $e) {
            throw BindingResolutionException::reflectionError("Callable resolution error.", $e);
        }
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
