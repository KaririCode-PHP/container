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
use KaririCode\Container\Exceptions\DependencyInjectionResolverException;
use KaririCode\Container\Helpers\ReflectionUtilsTrait;

/**
 * Class DependencyInjectionResolver
 *
 * The DependencyInjectionResolver class is the main class responsible for resolving dependencies
 * in the dependency injection container.
 *
 * @api
 */
class DependencyInjectionResolver implements DependencyInjectionResolverContract
{
    use ReflectionUtilsTrait;

    private MethodParameterResolver $methodParameterResolver;

    /**
     * The abstracts being built, outermost first: a key that comes back
     * while its own build runs is a circular dependency.
     *
     * @var array<string, true>
     */
    private array $resolving = [];

    public function __construct(
        private InstanceStore $instanceStore,
        private BindingRegistry $bindingRegistry,
        private DecoratorRegistry $decoratorRegistry,
    ) {
        $this->methodParameterResolver = new MethodParameterResolver($this);
    }

    /**
     * @param callable(mixed...): mixed $callable
     * @param array<string, mixed> $parameters
     */
    #[\Override]
    public function call(callable $callable, array $parameters = []): mixed
    {
        return $this->methodParameterResolver->resolveCallable($callable, $parameters);
    }

    /**
     * @param array<string, mixed> $parameters
     */
    #[\Override]
    public function make(string $abstract, array $parameters = []): object
    {
        $abstract = $this->resolveAlias($abstract);

        $instance = $this->instanceStore->getInstance($abstract);

        if (null !== $instance) {
            return $instance;
        }

        if (isset($this->resolving[$abstract])) {
            throw DependencyInjectionResolverException::circularDependency([...array_keys($this->resolving), $abstract]);
        }

        $this->resolving[$abstract] = true;

        try {
            return $this->resolveBinding($abstract, $parameters);
        } finally {
            unset($this->resolving[$abstract]);
        }
    }

    /**
     * Builds the binding of $abstract (or $abstract itself), applies the
     * decorators registered for the concrete class and then those registered
     * for $abstract, and keeps a singleton in the instance store.
     *
     * @param array<string, mixed> $parameters
     */
    private function resolveBinding(string $abstract, array $parameters): object
    {
        $binding = $this->bindingRegistry->getBinding($abstract);

        $concrete = $binding['concrete'] ?? $abstract;
        $allParameters = array_merge($binding['parameters'] ?? [], $parameters);

        $object = $this->resolveConcrete($abstract, $concrete, $allParameters);

        if (\is_string($concrete) && $concrete !== $abstract) {
            $object = $this->decoratorRegistry->applyDecorators($concrete, $object);
        }
        $object = $this->decoratorRegistry->applyDecorators($abstract, $object);

        if (null !== $this->bindingRegistry->getSingleton($abstract)) {
            $this->instanceStore->instance($abstract, $object);
        }

        return $object;
    }

    /**
     * @param string|(callable(mixed...): mixed) $concrete
     * @param array<string, mixed> $parameters
     */
    private function resolveConcrete(string $abstract, string|callable $concrete, array $parameters): object
    {
        if (\is_callable($concrete)) {
            $object = $this->methodParameterResolver->resolveCallable($concrete, $parameters);
            if (! \is_object($object)) {
                throw DependencyInjectionResolverException::factoryReturnedNoObject($abstract, get_debug_type($object));
            }

            return $object;
        }

        $reflector = $this->getReflectionClass($concrete);
        $constructor = $reflector->getConstructor();

        if (null === $constructor) {
            return $reflector->newInstance();
        }

        return $reflector->newInstanceArgs($this->resolveConstructorParameters($constructor->getParameters(), $parameters));
    }

    private function resolveAlias(string $abstract): string
    {
        return $this->instanceStore->getAlias($abstract) ?? $abstract;
    }

    /**
     * @param list<\ReflectionParameter> $constructorParams
     * @param array<string, mixed> $parameters
     * @return list<mixed>
     */
    private function resolveConstructorParameters(array $constructorParams, array $parameters): array
    {
        $resolver = new ConstructorParameterResolver($this);

        return $resolver->resolveConstructorParameters($constructorParams, $parameters);
    }

    #[\Override]
    public function getInstanceStore(): InstanceStore
    {
        return $this->instanceStore;
    }

    #[\Override]
    public function getBindingRegistry(): BindingRegistry
    {
        return $this->bindingRegistry;
    }

    #[\Override]
    public function getDecoratorRegistry(): DecoratorRegistry
    {
        return $this->decoratorRegistry;
    }
}
