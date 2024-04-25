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

use KaririCode\Container\Bindings\BindingRegistry;
use KaririCode\Container\Contracts\DecoratorRegistry;
use KaririCode\Container\Contracts\DependencyInjectionResolver as DependencyInjectionResolverContract;
use KaririCode\Container\Contracts\InstanceStore;
use KaririCode\Container\Exceptions\DependencyInjectionResolverException;
use ReflectionClass;

/*
 * Class DependencyInjectionResolver
 *
 * The DependencyInjectionResolver class is the main class responsible for resolving dependencies
 * in the dependency injection container.
 */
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

    /*
     * Resolves the dependency for the given abstract and returns the instance.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name).
     * @param array $parameters An array of parameters to pass to the concrete implementation's constructor.
     *
     * @return object The resolved instance.
     */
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

    /*
     * Retrieves the ReflectionClass instance for the given concrete implementation.
     *
     * @param string $concrete The concrete implementation class name.
     *
     * @return ReflectionClass The ReflectionClass instance.
     *
     * @throws DependencyResolverException If there is an error retrieving the ReflectionClass instance.
     */
    private function getReflectionClass(string $concrete): ReflectionClass
    {
        if (!class_exists($concrete)) {
            throw DependencyInjectionResolverException::classDoesNotExist($concrete);
        }

        return new ReflectionClass($concrete);
    }

    private function resolveConstructorParameters(array $constructorParams, array $parameters): array
    {
        $resolver = new ConstructorParameterResolver(
            $this->bindingRegistry,
            $this
        );
        return $resolver->resolveConstructorParameters($constructorParams, $parameters);
    }

    /*
     * Calls a callable with the resolved dependencies.
     *
     * @param callable $callable The callable to be invoked.
     * @param array $parameters An array of parameters to pass to the callable.
     *
     * @return mixed The return value of the callable.
     */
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
