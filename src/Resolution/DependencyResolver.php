<?php

namespace KaririCode\Container\Resolution;

use KaririCode\Container\Contracts\Binding;
use KaririCode\Container\Contracts\DependencyResolver as DependencyResolverContract;
use KaririCode\Container\Exceptions\BindingResolutionException;
use ReflectionFunction;
use ReflectionMethod;

class DependencyResolver implements DependencyResolverContract
{
    public function __construct(private Binding $bindingManager)
    {
    }

    public function resolveConstructorParameters(array $constructorParams, array $parameters): array
    {
        $resolved = [];

        foreach ($constructorParams as $param) {
            $paramName = $param->getName();
            $paramType = $param->getType();

            if (array_key_exists($paramName, $parameters)) {
                $resolved[] = $parameters[$paramName];
                continue;
            }

            if ($paramType && !$paramType->isBuiltin()) {
                $resolved[] = $this->resolveConcreteImplementation($paramType->getName());
            } elseif ($param->isDefaultValueAvailable()) {
                $resolved[] = $param->getDefaultValue();
            } else {
                throw BindingResolutionException::invalidParameter($paramName, 'Constructor');
            }
        }

        return $resolved;
    }

    public function resolveCallable(callable $callable, array $parameters): mixed
    {
        $reflector = is_array($callable) ? new ReflectionMethod($callable[0], $callable[1]) : new ReflectionFunction($callable);

        $callableParams = $reflector->getParameters();
        $resolvedParams = [];

        foreach ($callableParams as $param) {
            $paramName = $param->getName();

            if (array_key_exists($paramName, $parameters)) {
                $resolvedParams[] = $parameters[$paramName];
            } elseif ($param->isDefaultValueAvailable()) {
                $resolvedParams[] = $param->getDefaultValue();
            } else {
                throw BindingResolutionException::invalidParameter($paramName, 'Callable');
            }
        }

        return $reflector->invokeArgs($callable, $resolvedParams);
    }

    private function resolveConcreteImplementation(string $abstract): object
    {
        if (interface_exists($abstract)) {
            $binding = $this->bindingManager->getBinding($abstract);

            if ($binding) {
                $concrete = $binding['concrete'];
                return $this->resolveConcreteImplementation($concrete);
            } else {
                throw BindingResolutionException::nonInstantiable($abstract);
            }
        }

        if (!class_exists($abstract)) {
            throw BindingResolutionException::classDoesNotExists($abstract);
        }

        return new $abstract();
    }
}
