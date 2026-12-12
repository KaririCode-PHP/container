<?php

declare(strict_types=1);

namespace KaririCode\Container\Helpers;

use Closure;
use KaririCode\Container\Exceptions\BindingRegistryException;
use ReflectionFunction;
use ReflectionNamedType;
use ReflectionParameter;

/**
 * @internal
 */
trait BindingValidationTrait
{
    /**
     * A class name must name a class or an interface; a closure must declare
     * class or interface types that exist.
     *
     * @param string|(callable(mixed...): mixed)|null $concrete
     */
    private function ensureConcreteIsInstantiable(string|callable|null $concrete): void
    {
        if (\is_string($concrete)) {
            $this->checkClassOrInterface($concrete);
        } elseif ($concrete instanceof Closure) {
            $this->checkCallableParameters($concrete);
        }
    }

    private function checkClassOrInterface(string $classOrInterface): void
    {
        if (! class_exists($classOrInterface) && ! interface_exists($classOrInterface)) {
            throw BindingRegistryException::unresolvableType($classOrInterface);
        }
    }

    /**
     * Only the declared parameter types are read, so any closure fits.
     *
     * @phpstan-param Closure(mixed...): mixed $callable
     * @psalm-param Closure $callable
     */
    private function checkCallableParameters(Closure $callable): void
    {
        $reflector = new ReflectionFunction($callable);
        foreach ($reflector->getParameters() as $parameter) {
            $this->checkParameterType($parameter);
        }
    }

    private function checkParameterType(ReflectionParameter $parameter): void
    {
        $parameterType = $parameter->getType();
        if ($parameterType instanceof ReflectionNamedType && ! $parameterType->isBuiltin()) {
            $className = $parameterType->getName();
            $this->checkClassOrInterface($className);
        }
    }
}
