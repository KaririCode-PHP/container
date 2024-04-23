<?php

namespace KaririCode\Container;

use KaririCode\Container\Contracts\ContainerBinding;
use KaririCode\Container\Contracts\ContainerDecorator;
use KaririCode\Container\Contracts\ContainerExtension;
use KaririCode\Container\Contracts\ContainerInstance;
use KaririCode\Container\Contracts\ContainerResolution;
use KaririCode\Container\Contracts\Decorator;
use KaririCode\Container\Exceptions\BindingResolutionException;
use KaririCode\Container\Resolvers\DependencyResolver;
use ReflectionClass;
use ReflectionException;

/**
 * Manages container resolution and callables.
 */
class ResolutionManager implements ContainerResolution
{
    protected array $extendedBindings = [];

    /**
     * @param ContainerInstance|InstanceManager $instanceManager
     */
    public function __construct(
        private ContainerInstance $instanceManager,
        private ContainerExtension $extensionManager,
        private ContainerDecorator $decoratorManager,
        private DependencyResolver $dependencyResolver,
    ) {
    }

    /**
     * Resolve a component instance from the container.
     *
     * @template T
     * @param string|callable $abstract
     * @param array $parameters
     * @return T
     * @throws BindingResolutionException
     */
    public function make(string|callable $abstract, array $parameters = []): object
    {
        $abstract = $this->instanceManager->getAlias($abstract) ?? $abstract;


        if ($instance = $this->instanceManager->getInstance($abstract)) {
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
        $dependencies = $constructor
        ? $this->dependencyResolver->resolveConstructorParameters($constructor->getParameters(), $parameters)
        : [];

        $object = $constructor ? $reflector->newInstanceArgs($dependencies) : new $concrete();

        return $this->applyExtensionsAndDecorators($concrete, $object);
    }

    private function applyExtensionsAndDecorators(string $abstract, object $object): object
    {
        $object = $this->extensionManager->applyExtensions($abstract, $object);
        return $this->decoratorManager->applyDecorators($abstract, $object);
    }

    /**
     * Call a callable with resolved dependencies.
     *
     * @param callable $callable
     * @param array $parameters
     * @return mixed
     */
    public function call(callable $callable, array $parameters = []): mixed
    {
        return $this->dependencyResolver->resolveCallable($callable, $parameters);
    }

    /**
     * Extend a bound abstract in the container.
     *
     * @param string $abstract
     * @param callable $closure
     */
    public function extend(string $abstract, callable $closure): void
    {
        $this->extendedBindings[$abstract][] = $closure;
    }

    /**
     * Registra um decorator para um tipo específico.
     *
     * @param string $abstract O tipo a ser decorado.
     * @param string|Decorator $decorator O decorator a ser registrado.
     */
    public function decorate(string $abstract, string|Decorator $decorator): void
    {
        $this->decoratorManager->registerDecorator($abstract, $decorator);
    }
}
