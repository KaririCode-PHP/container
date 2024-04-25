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
use KaririCode\Container\Contracts\DependencyInjectionResolver;
use KaririCode\Container\Exceptions\DependencyInjectionResolverException;

/*
 * Class ConstructorParameterResolver
 *
 * The ConstructorParameterResolver class is responsible for resolving constructor parameters
 * in the dependency injection container.
 */
final class ConstructorParameterResolver
{
    use ParameterResolverTrait;
    /*
     * @param BindingRegistry $bindingRegistry The BindingRegistry instance.
     * @param DependencyResolver $dependencyResolver The DependencyResolver instance.
     */
    public function __construct(
        private BindingRegistry $bindingRegistry,
        private DependencyInjectionResolver $dependencyInjectionResolver
    ) {
    }

    /*
     * Resolves the constructor parameters for the given parameters and provided parameters.
     *
     * @param array $constructorParams The constructor parameters to be resolved.
     * @param array $parameters The provided parameters.
     *
     * @return array The resolved parameters.
     *
     * @throws DependencyResolverException If an invalid parameter is encountered.
     */
    public function resolveConstructorParameters(
        array $constructorParams,
        array $parameters
    ): array {
        $resolvedParameters = [];

        foreach ($constructorParams as $param) {
            $paramName = $param->getName();
            $paramType = $param->getType();

            if ($this->isParameterAvailable($paramName, $parameters)) {
                $resolvedParameters[] = $parameters[$paramName];
            } elseif ($this->isClassOrInterface($paramType)) {
                $resolvedParameters[] = $this->resolveDependency($paramType->getName());
            } elseif ($param->isDefaultValueAvailable()) {
                $resolvedParameters[] = $param->getDefaultValue();
            } else {
                throw DependencyInjectionResolverException::invalidParameter($paramName, 'Constructor');
            }
        }

        return $resolvedParameters;
    }


    /*
     * Resolves the dependency for the given abstract.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name).
     *
     * @return object The resolved dependency.
     *
     * @throws DependencyResolverException If the class does not exist or there is an error resolving the dependency.
     */
    private function resolveDependency(string $abstract): object
    {
        if ($this->doesClassExist($abstract)) {
            $binding = $this->bindingRegistry->getBinding($abstract);
            if ($binding) {
                $concrete = $binding['concrete'];
                return $this->resolveDependency($concrete);
            }

            return $this->dependencyInjectionResolver->make($abstract);
        }

        throw DependencyInjectionResolverException::classDoesNotExist($abstract);
    }
}
