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

namespace KaririCode\Container\Resolution\Resolvers;

use KaririCode\Container\Contracts\BindingRegistry;
use KaririCode\Container\Contracts\DecoratorRegistry;
use KaririCode\Container\Contracts\DependencyInjectionResolver as DependencyInjectionResolverContract;
use KaririCode\Container\Contracts\InstanceStore;
use KaririCode\Container\Helpers\ReflectionUtilsTrait;

/*
 * Class DependencyInjectionResolver
 *
 * The DependencyInjectionResolver class is the main class responsible for resolving dependencies
 * in the dependency injection container.
 */
class DependencyInjectionResolver implements DependencyInjectionResolverContract
{
    use ReflectionUtilsTrait;

    private MethodParameterResolver $methodParameterResolver;

    public function __construct(
        private InstanceStore $instanceStore,
        private BindingRegistry $bindingRegistry,
        private DecoratorRegistry $decoratorRegistry
    ) {
        $this->methodParameterResolver = new MethodParameterResolver($this);
    }

    public function call(callable $callable, array $parameters = []): mixed
    {
        return $this->methodParameterResolver->resolveCallable($callable, $parameters);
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

    private function resolveBinding(string $abstract, array $parameters): object
    {
        $binding = $this->bindingRegistry->getBinding($abstract);

        $concrete = $binding['concrete'] ?? $abstract;
        $bindingParameters = $binding['parameters'] ?? [];

        $allParameters = array_merge($bindingParameters, $parameters);


        $object = $this->resolveConcrete($concrete, $allParameters);

        if ($this->bindingRegistry->getSingleton($abstract)) {
            $this->instanceStore->instance($abstract, $object);
        }

        return $object;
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

    private function resolveAlias(string $abstract): string
    {
        return $this->instanceStore->getAlias($abstract) ?? $abstract;
    }

    private function resolveConstructorParameters(array $constructorParams, array $parameters): array
    {
        $resolver = new ConstructorParameterResolver(
            $this->bindingRegistry,
            $this
        );
        return $resolver->resolveConstructorParameters($constructorParams, $parameters);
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
