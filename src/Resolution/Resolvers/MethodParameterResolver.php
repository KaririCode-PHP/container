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
use KaririCode\Container\Helpers\MethodValidatorTrait;
use KaririCode\Container\Helpers\ParameterResolverTrait;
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
    use MethodValidatorTrait;
    use ParameterResolverTrait;

    public function __construct(
        private DependencyInjectionResolver $dependencyInjectionResolver
    ) {

    }

    public function resolveCallable(callable $callable, array $providedParameters = []): mixed
    {
        $reflector = $this->getCallableReflection($callable);

        $callableParams = $reflector->getParameters();
        $resolvedParameters = [];

        foreach ($callableParams as $param) {
            $paramType = $param->getType() ;
            $paramName = $param->getName();


            if ($this->isParameterAvailable($paramName, $providedParameters)) {
                $resolvedParameters[] = $providedParameters[$paramName];
            } elseif ($paramType && !$paramType->isBuiltin()) {
                $resolvedParameters[] = $this->dependencyInjectionResolver->make($paramType->getName());
            } elseif ($param->isDefaultValueAvailable()) {
                $resolvedParameters[] = $param->getDefaultValue();
            } else {
                throw DependencyInjectionResolverException::invalidParameter($paramName, 'Callable');
            }

        }

        return $this->invokeMethod($reflector, $callable, $resolvedParameters);
    }

    private function invokeMethod(
        ReflectionFunction|ReflectionMethod $reflector,
        callable $callable,
        array $resolvedParams
    ): mixed {
        if ($reflector instanceof ReflectionMethod) {
            return $reflector->invokeArgs($callable[0], $resolvedParams);
        }

        return $reflector->invokeArgs($resolvedParams);
    }
}
