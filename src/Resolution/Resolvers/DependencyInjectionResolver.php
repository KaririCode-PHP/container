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
use ReflectionException;

/*
 * Class DependencyInjectionResolver
 *
 * The DependencyInjectionResolver class is the main class responsible for resolving dependencies
 * in the dependency injection container.
 */
class DependencyInjectionResolver implements DependencyInjectionResolverContract
{
    /*
     * @var MethodParameterResolver The MethodParameterResolver instance.
     */
    private MethodParameterResolver $methodParameterResolver;

    /*
     * DependencyInjectionResolver constructor.
     *
     * @param InstanceStore $instanceStore The InstanceStore instance.
     * @param BindingRegistry $bindingRegistry The BindingRegistry instance.
     * @param DecoratorRegistry $decoratorRegistry The DecoratorRegistry instance.
     */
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


    /*
     * Resolves the alias for the given abstract.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name).
     *
     * @return string The resolved alias or the original abstract if no alias exists.
     */
    private function resolveAlias(string $abstract): string
    {
        return $this->instanceStore->getAlias($abstract) ?? $abstract;
    }


    /*
     * Resolves the binding for the given abstract and parameters.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name).
     * @param array $parameters An array of parameters to pass to the concrete implementation's constructor.
     *
     * @return object The resolved instance.
     */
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


    /*
     * Resolves the concrete implementation or callable and returns the instance.
     *
     * @param string|callable $concrete The concrete implementation or a callable that returns the instance.
     * @param array $parameters An array of parameters to pass to the concrete implementation's constructor.
     * @return object The resolved instance.
     */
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
        try {
            return new ReflectionClass($concrete);
        } catch (ReflectionException $e) {
            throw DependencyInjectionResolverException::reflectionError($concrete, $e);
        }
    }

    /*
     * Resolves the constructor parameters for the given parameters and provided parameters.
     *
     * @param array $constructorParams The constructor parameters to be resolved.
     * @param array $parameters The provided parameters.
     *
     * @return array The resolved parameters.
     */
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

    /*
     * Retrieves the InstanceStore instance.
     *
     * @return InstanceStore The InstanceStore instance.
     */
    public function getInstanceStore(): InstanceStore
    {
        return $this->instanceStore;
    }

    /*
     * Retrieves the BindingRegistry instance.
     *
     * @return BindingRegistry The BindingRegistry instance.
     */
    public function getBindingRegistry(): BindingRegistry
    {
        return $this->bindingRegistry;
    }

    /*
     * Retrieves the DecoratorRegistry instance.
     *
     * @return DecoratorRegistry The DecoratorRegistry instance.
     */
    public function getDecoratorRegistry(): DecoratorRegistry
    {
        return $this->decoratorRegistry;
    }
}
