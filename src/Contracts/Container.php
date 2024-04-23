<?php

declare(strict_types=1);

namespace KaririCode\Container\Contracts;

interface Container extends Resolution
{
    public function call(callable $callable, array $parameters = []): mixed;

    public function extend(string $abstract, callable $closure): void;

    public function decorate(string $abstract, string|Decorator $decorator): void;

    public function alias(string $abstract, string $alias): void;

    public function instance(): Instance;

    public function binding(): Binding;
}
