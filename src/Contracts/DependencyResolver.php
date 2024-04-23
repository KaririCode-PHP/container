<?php

namespace KaririCode\Container\Contracts;

interface DependencyResolver
{
    public function resolveConstructorParameters(array $constructorParams, array $parameters): array;

    public function resolveCallable(callable $callable, array $parameters): mixed;
}
