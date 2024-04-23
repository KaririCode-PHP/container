<?php

declare(strict_types=1);

namespace KaririCode\Container\Contracts;

interface Resolution
{
    public function make(string|callable $abstract, array $parameters = []): object;

    public function call(callable $callable, array $parameters = []): mixed;
}
