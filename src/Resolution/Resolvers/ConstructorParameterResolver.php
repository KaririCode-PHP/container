<?php

namespace KaririCode\Container\Resolution\Resolvers;

use KaririCode\Container\Contracts\BindingRegistry;
use KaririCode\Container\Contracts\DependencyResolver;
use KaririCode\Container\Exceptions\BindingResolutionException;

class ConstructorParameterResolver
{
    public function __construct(
        private BindingRegistry $bindingRegistry,
        private DependencyResolver $dependencyResolver
    ) {
    }

    public function resolveConstructorParameters(
        array $constructorParams,
        array $parameters
    ): array {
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

    private function resolveConcreteImplementation(string $abstract): object
    {
        if (interface_exists($abstract)) {
            $binding = $this->bindingRegistry->getBinding($abstract);
            if ($binding) {
                $concrete = $binding['concrete'];
                return $this->resolveConcreteImplementation($concrete);
            } else {
                throw BindingResolutionException::nonInstantiable($abstract);
            }
        }

        if (!class_exists($abstract)) {
            throw BindingResolutionException::classDoesNotExist($abstract);
        }

        return $this->dependencyResolver->make($abstract);
    }
}
