<?php

namespace KaririCode\Container\Resolvers;

use KaririCode\Container\Contracts\ContainerBinding;
use KaririCode\Container\Exceptions\BindingResolutionException;
use ReflectionMethod;
use ReflectionParameter;

/**
 * Resolves dependencies for the container.
 */
class DependencyResolver
{
    public function __construct(
        private ContainerBinding $bindingManager
    ) {

    }
    /**
     * Resolve constructor parameters for an instantiable class.
     *
     * @param ReflectionParameter[] $constructorParams The parameters required by the constructor.
     * @param array $parameters Additional parameters to use for resolution.
     * @return array The resolved parameters for instantiation.
     * @throws BindingResolutionException If resolution fails.
     */
    public function resolveConstructorParameters(array $constructorParams, array $parameters): array
    {
        $resolved = [];

        // Resolve each constructor parameter
        foreach ($constructorParams as $param) {
            $paramName = $param->getName();
            $paramType = $param->getType();

            // Check if there's an exact parameter match in the provided parameters
            if (array_key_exists($paramName, $parameters)) {
                $resolved[] = $parameters[$paramName];
                continue;
            }

            // If a type hint exists, resolve based on the expected type
            if ($paramType && !$paramType->isBuiltin()) {
                $resolved[] = $this->resolveConcreteImplementation($paramType->getName());
            } else {
                // If no type hint, check if there's a default value
                if ($param->isDefaultValueAvailable()) {
                    $resolved[] = $param->getDefaultValue();
                } else {
                    throw BindingResolutionException::invalidParameter($paramName, 'Constructor');
                }
            }
        }

        return $resolved;
    }

    /**
     * Resolve a callable's dependencies.
     *
     * @param callable $callable The callable to be resolved.
     * @param array $parameters Additional parameters to use for resolution.
     * @return mixed The result of calling the callable with resolved dependencies.
     * @throws BindingResolutionException If resolution fails.
     */
    public function resolveCallable(callable $callable, array $parameters): mixed
    {
        // Determine the callable's type
        $reflector = is_array($callable) ? new ReflectionMethod($callable[0], $callable[1]) : new \ReflectionFunction($callable);

        // Get the callable's parameters and resolve them
        $callableParams = $reflector->getParameters();
        $resolvedParams = [];

        foreach ($callableParams as $param) {
            $paramName = $param->getName();

            // Resolve from the provided parameters or default values
            if (array_key_exists($paramName, $parameters)) {
                $resolvedParams[] = $parameters[$paramName];
            } else {
                if ($param->isDefaultValueAvailable()) {
                    $resolvedParams[] = $param->getDefaultValue();
                } else {
                    throw BindingResolutionException::invalidParameter($paramName, 'Callable');
                }
            }
        }

        // Invoke the callable with the resolved parameters
        return $reflector->invokeArgs($callable, $resolvedParams);
    }

    /**
 * Resolve a concrete implementation for a given abstract (interface, abstract class or alias).
 *
 * @param string $abstract The abstract to be resolved.
 * @return object The resolved concrete implementation.
 * @throws BindingResolutionException If the abstract cannot be resolved.
 */
    protected function resolveConcreteImplementation(string $abstract): object
    {
        if (interface_exists($abstract)) {
            // If it's an interface, get the concrete implementation from the BindingManager
            $binding = $this->bindingManager->getBinding($abstract);

            if ($binding) {
                $concrete = $binding['concrete'];
                return $this->resolveConcreteImplementation($concrete);
            } else {
                throw BindingResolutionException::nonInstantiable($abstract);
            }
        }

        if (!class_exists($abstract)) {
            throw BindingResolutionException::classDosNotExists($abstract);
        }

        return new $abstract();
    }
}
