<?php

namespace KaririCode\Container\Resolution\Resolvers;

use Closure;
use KaririCode\Container\Contracts\BindingRegistry;
use KaririCode\Container\Contracts\DependencyResolver;
use KaririCode\Container\Exceptions\BindingResolutionException;
use ReflectionFunction;
use ReflectionMethod;

class MethodParameterResolver
{
    public function __construct(
        private BindingRegistry $bindingRegistry,
        private DependencyResolver $dependencyResolver
    ) {
    }

    public function resolveCallable(callable $callable, array $parameters): mixed
    {
        $reflector = is_array($callable)
            ? new ReflectionMethod($callable[0], $callable[1])
            : new ReflectionFunction(Closure::fromCallable($callable));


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

        return is_array($callable)
            ? $reflector->invokeArgs($callable[0], $resolvedParams)
            : $reflector->invokeArgs($resolvedParams);
    }
}
