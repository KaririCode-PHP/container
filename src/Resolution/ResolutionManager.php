<?php

namespace KaririCode\Container\Resolution;

use KaririCode\Container\Contracts\DependencyResolver;
use KaririCode\Container\Contracts\Decorator;
use KaririCode\Container\Contracts\DecoratorManager;
use KaririCode\Container\Contracts\Extension;
use KaririCode\Container\Contracts\Instance;
use KaririCode\Container\Contracts\Resolution;
use KaririCode\Container\Exceptions\BindingResolutionException;
use ReflectionClass;
use ReflectionException;

class ResolutionManager implements Resolution
{
    public function __construct(
        private Instance $instance,
        private Extension $extension,
        private DecoratorManager $decoratorManager,
        private DependencyResolver $dependencyResolver
    ) {
    }

    public function make(string|callable $abstract, array $parameters = []): object
    {
        $abstract = $this->instance->getAlias($abstract) ?? $abstract;

        if ($instance = $this->instance->getInstance($abstract)) {
            return $instance;
        }

        return $this->resolve($abstract, $parameters);
    }

    private function resolve(string|callable $concrete, array $parameters): object
    {
        if (is_callable($concrete)) {
            return $this->dependencyResolver->resolveCallable($concrete, $parameters);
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
        $dependencies = $constructor ? $this->dependencyResolver->resolveConstructorParameters($constructor->getParameters(), $parameters) : [];
        $object = $constructor ? $reflector->newInstanceArgs($dependencies) : new $concrete();

        return $this->applyExtensionsAndDecorators($concrete, $object);
    }

    private function applyExtensionsAndDecorators(string $abstract, object $object): object
    {
        $object = $this->extension->applyExtensions($abstract, $object);
        return $this->decoratorManager->applyDecorators($abstract, $object);
    }

    public function call(callable $callable, array $parameters = []): mixed
    {
        return $this->dependencyResolver->resolveCallable($callable, $parameters);
    }
}
