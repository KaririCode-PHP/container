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
use ReflectionFunction;
use ReflectionMethod;
use ReflectionNamedType;

/**
 * Class MethodParameterResolver
 *
 * The MethodParameterResolver class is responsible for resolving method parameters and callables
 * in the dependency injection container.
 *
 * @internal
 */
final class MethodParameterResolver
{
    use ReflectionUtilsTrait;
    use ParameterResolverTrait;

    public function __construct(
        private DependencyInjectionResolver $dependencyInjectionResolver,
    ) {}

    /**
     * Calls $callable with its parameters resolved: a value given by name, an
     * instance from the container for a class or interface type, or the default.
     *
     * @param callable(mixed...): mixed $callable
     * @param array<string, mixed> $providedParameters Arguments by parameter name.
     */
    public function resolveCallable(callable $callable, array $providedParameters = []): mixed
    {
        $reflector = $this->getCallableReflection($callable);
        $resolvedParameters = [];

        foreach ($reflector->getParameters() as $param) {
            $paramType = $param->getType();
            $paramName = $param->getName();

            if ($this->isParameterAvailable($paramName, $providedParameters)) {
                $resolvedParameters[] = $providedParameters[$paramName];
            } elseif ($paramType instanceof ReflectionNamedType && ! $paramType->isBuiltin()) {
                $resolvedParameters[] = $this->dependencyInjectionResolver->make($paramType->getName());
            } elseif ($param->isDefaultValueAvailable()) {
                $resolvedParameters[] = $param->getDefaultValue();
            } else {
                throw DependencyInjectionResolverException::invalidParameter($paramName, 'Callable');
            }
        }

        return $this->invokeMethod($reflector, $callable, $resolvedParameters);
    }

    /**
     * A static method is invoked without an object: passing the class name, as
     * an array callable holds it, made ReflectionMethod::invokeArgs() throw.
     *
     * @param callable(mixed...): mixed $callable
     * @param list<mixed> $resolvedParams
     */
    private function invokeMethod(
        ReflectionFunction|ReflectionMethod $reflector,
        callable $callable,
        array $resolvedParams,
    ): mixed {
        if ($reflector instanceof ReflectionMethod) {
            $object = \is_array($callable) && \is_object($callable[0]) && ! $reflector->isStatic() ? $callable[0] : null;

            return $reflector->invokeArgs($object, $resolvedParams);
        }

        return $reflector->invokeArgs($resolvedParams);
    }
}
