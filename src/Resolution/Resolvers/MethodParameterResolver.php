<?php

namespace KaririCode\Container\Resolution\Resolvers;

use KaririCode\Container\Exceptions\DependencyResolverException;
use ReflectionFunction;
use ReflectionMethod;

final class MethodParameterResolver
{
    use ParameterResolverTrait;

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

    // Resolve um callable e seus parâmetros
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
                throw DependencyResolverException::invalidParameter($paramName, 'Callable');
            }
        }

        // Invoca o método com os parâmetros resolvidos
        return $this->invokeMethod($reflector, $callable, $resolvedParameters);
    }
}
