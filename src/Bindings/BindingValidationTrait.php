<?php

declare(strict_types=1);

namespace KaririCode\Container\Bindings;

use KaririCode\Container\Exceptions\BindingRegistryException;
use ReflectionFunction;
use ReflectionNamedType;
use ReflectionParameter;
use Closure;

trait BindingValidationTrait
{
    private function ensureConcreteIsInstantiable(string|callable|null $concrete): void
    {
        if (is_string($concrete)) {
            $this->checkClassOrInterface($concrete);
        } elseif (is_callable($concrete)) {
            if ($concrete instanceof Closure || is_string($concrete)) {
                $this->checkCallableParameters($concrete);
            }
        }
    }

    private function checkClassOrInterface(string $classOrInterface): void
    {
        if (!class_exists($classOrInterface) && !interface_exists($classOrInterface)) {
            throw BindingRegistryException::unresolvableType($classOrInterface);
        }
    }

    private function checkCallableParameters(callable $callable): void
    {
        $reflector = new ReflectionFunction($callable);
        foreach ($reflector->getParameters() as $parameter) {
            $this->checkParameterType($parameter);
        }
    }

    private function checkParameterType(ReflectionParameter $parameter): void
    {
        $parameterType = $parameter->getType();
        if ($parameterType instanceof ReflectionNamedType && !$parameterType->isBuiltin()) {
            $className = $parameterType->getName();
            $this->checkClassOrInterface($className);
        }
    }
}
