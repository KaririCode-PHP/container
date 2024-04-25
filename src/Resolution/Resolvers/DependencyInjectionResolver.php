<?php

namespace KaririCode\Container\Resolution\Resolvers;

use KaririCode\Container\Bindings\BindingRegistry;
use KaririCode\Container\Contracts\DecoratorRegistry;
use KaririCode\Container\Contracts\DependencyInjectionResolver as DependencyInjectionResolverContract;
use KaririCode\Container\Contracts\InstanceStore;
use KaririCode\Container\Exceptions\DependencyInjectionResolverException;
use ReflectionClass;
use ReflectionException;

class DependencyInjectionResolver implements DependencyInjectionResolverContract
{
    private MethodParameterResolver $methodParameterResolver;

    public function __construct(
        private InstanceStore $instanceStore,
        private BindingRegistry $bindingRegistry,
        private DecoratorRegistry $decoratorRegistry
    ) {
        $this->methodParameterResolver = new MethodParameterResolver();
    }

    public function make(string $abstract, array $parameters = []): object
    {
        $abstract = $this->resolveAlias($abstract);

        $instance = $this->instanceStore->getInstance($abstract);
        if ($instance) {
            return $instance;
        }

        return $this->resolveBinding($abstract, $parameters);
    }

    private function resolveAlias(string $abstract): string
    {
        return $this->instanceStore->getAlias($abstract) ?? $abstract;
    }

    private function resolveBinding(string $abstract, array $parameters): object
    {
        $binding = $this->bindingRegistry->getBinding($abstract);

        if ($binding) {
            $concrete = $binding['concrete'];
            $bindingParameters = $binding['parameters'] ?? [];
            $allParameters = array_merge($bindingParameters, $parameters);

            return $this->resolveConcrete($concrete, $allParameters);
        }

        return $this->resolveConcrete($abstract, $parameters);
    }

    private function resolveConcrete(string|callable $concrete, array $parameters): object
    {
        if (is_callable($concrete)) {
            return $this->methodParameterResolver->resolveCallable($concrete, $parameters);
        }

        $reflector = $this->getReflectionClass($concrete);

        if ($reflector->getConstructor()) {
            $dependencies = $this->resolveConstructorParameters($reflector->getConstructor()->getParameters(), $parameters);
            $object = $reflector->newInstanceArgs($dependencies);
        } else {
            $object = $reflector->newInstance();
        }

        return $this->decoratorRegistry->applyDecorators($concrete, $object);
    }

    private function getReflectionClass(string $concrete): ReflectionClass
    {
        try {
            return new ReflectionClass($concrete);
        } catch (ReflectionException $e) {
            throw DependencyInjectionResolverException::reflectionError($concrete, $e);
        }
    }

    private function resolveConstructorParameters(array $constructorParams, array $parameters): array
    {
        $resolver = new ConstructorParameterResolver(
            $this->bindingRegistry,
            $this
        );
        return $resolver->resolveConstructorParameters($constructorParams, $parameters);
    }

    public function call(callable $callable, array $parameters = []): mixed
    {
        return $this->methodParameterResolver->resolveCallable($callable, $parameters);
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
