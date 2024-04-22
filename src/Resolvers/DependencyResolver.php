<?php

namespace KaririCode\Container\Resolvers;

use KaririCode\Container\Exceptions\BindingResolutionException;
use ReflectionParameter;

/**
 * Resolves dependencies for the container.
 */
class DependencyResolver
{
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
                $resolved[] = $this->resolveByType($paramType->getName());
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
        $reflector = is_array($callable) ? new \ReflectionMethod($callable[0], $callable[1]) : new \ReflectionFunction($callable);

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
     * Resolve an object by its type.
     *
     * @param string $type The type to be resolved.
     * @return object The resolved object.
     */
    protected function resolveByType(string $type): object
    {
        // Logic to resolve by type
        // This can involve creating an instance of the specified type
        return new $type();
    }
}
