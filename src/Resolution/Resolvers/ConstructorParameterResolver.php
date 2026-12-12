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

use KaririCode\Container\Contracts\DependencyInjectionResolver;
use KaririCode\Container\Exceptions\DependencyInjectionResolverException;
use KaririCode\Container\Helpers\ParameterResolverTrait;
use KaririCode\Container\Helpers\ReflectionUtilsTrait;

/**
 * Class ConstructorParameterResolver
 *
 * The ConstructorParameterResolver class is responsible for resolving constructor parameters
 * in the dependency injection container.
 *
 * @internal
 */
final class ConstructorParameterResolver
{
    use ReflectionUtilsTrait;
    use ParameterResolverTrait;

    public function __construct(
        private DependencyInjectionResolver $dependencyInjectionResolver,
    ) {}

    /**
     * @param list<\ReflectionParameter> $constructorParams
     * @param array<string, mixed> $parameters Arguments by parameter name.
     * @return list<mixed>
     */
    public function resolveConstructorParameters(
        array $constructorParams,
        array $parameters,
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

    /**
     * The container resolves the dependency as make() would: through its
     * alias, a stored instance, its binding (a class or a factory), the
     * singleton store and the decorators. Following the binding here instead
     * built a new object for a singleton and failed on a factory binding.
     */
    private function resolveDependency(string $abstract): object
    {
        if (! $this->doesClassExist($abstract)) {
            throw DependencyInjectionResolverException::classDoesNotExist($abstract);
        }

        return $this->dependencyInjectionResolver->make($abstract);
    }
}
