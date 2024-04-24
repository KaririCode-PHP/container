<?php

declare(strict_types=1);

namespace KaririCode\Container\Contracts;

interface Container
{
    public function bind(string $abstract, string|callable|null $concrete = null, array $parameters = []): void;
    public function singleton(string $abstract, string|callable|null $concrete = null): void;
    public function make(string|callable $abstract, array $parameters = []): object;
    public function call(callable $callable, array $parameters = []): mixed;
    public function decorate(string $abstract, Decorator|string $decorator): void;
    public function alias(string $abstract, string $alias): void;
}
