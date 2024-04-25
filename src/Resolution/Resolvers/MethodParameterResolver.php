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

use KaririCode\Container\Exceptions\DependencyInjectionResolverException;
use ReflectionFunction;
use ReflectionMethod;

/*
 * Class MethodParameterResolver
 *
 * The MethodParameterResolver class is responsible for resolving method parameters and callables
 * in the dependency injection container.
 */
final class MethodParameterResolver
{
    use ParameterResolverTrait;

    /*
     * Invokes the given method or callable with the resolved parameters.
     *
     * @param ReflectionFunction|ReflectionMethod $reflector The reflection object for the method or callable.
     * @param callable $callable The callable to be invoked.
     * @param array $resolvedParams The resolved parameters.
     *
     * @return mixed The return value of the callable.
     */

    private function invokeMethod(
        ReflectionFunction|ReflectionMethod $reflector,
        callable $callable,
        array $resolvedParams
    ): mixed {
        if (is_array($callable)) {
            return $reflector->invokeArgs($callable[0], $resolvedParams);
        }

        return $reflector->invokeArgs($resolvedParams);
    }


    /*
     * Resolves the callable and its parameters.
     *
     * @param callable $callable The callable to be resolved.
     * @param array $providedParameters An array of provided parameters.
     *
     * @return mixed The return value of the callable.
     *
     * @throws DependencyResolverException If an invalid parameter is encountered.
     */
    public function resolveCallable(
        callable $callable,
        array $providedParameters = []
    ): mixed {
        $reflector = $this->getCallableReflection($callable);

        $callableParams = $reflector->getParameters();
        $resolvedParameters = [];

        foreach ($callableParams as $param) {
            $paramName = $param->getName();

            if ($this->isParameterAvailable($paramName, $providedParameters)) {
                $resolvedParameters[] = $providedParameters[$paramName];
            } elseif ($param->isDefaultValueAvailable()) {
                $resolvedParameters[] = $param->getDefaultValue();
            } else {
                throw DependencyInjectionResolverException::invalidParameter($paramName, 'Callable');
            }
        }

        // Invokes the method or callable with the resolved parameters
        return $this->invokeMethod($reflector, $callable, $resolvedParameters);
    }
}
