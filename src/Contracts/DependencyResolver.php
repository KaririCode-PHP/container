<?php

namespace KaririCode\Container\Contracts;

interface DependencyResolver
{
    public function make(string|callable $abstract, array $parameters = []): object;
    public function call(callable $callable, array $parameters = []): mixed;
}
