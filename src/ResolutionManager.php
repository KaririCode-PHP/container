<?php

namespace KaririCode\Container;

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

        try {
            $reflector = new ReflectionClass($abstract);
        } catch (ReflectionException $e) {
            throw new BindingResolutionException("Error reflecting class {$abstract}.", 0, $e);
        }

        if (!$reflector->isInstantiable()) {
            throw new BindingResolutionException("Cannot instantiate class {$abstract}.");
        }

        $object = is_null($reflector->getConstructor())
            ? new $abstract()
            : $reflector->newInstanceArgs(
                $this->dependencyResolver->resolveConstructorParameters(
                    $reflector->getConstructor()->getParameters(),
                    $parameters
                )
            );

        $object = $this->extensionManager->applyExtensions($abstract, $object);

        // Usar o DecoratorManager para aplicar os decorators
        $object = $this->decoratorManager->applyDecorators($abstract, $object);

        return $object;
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
