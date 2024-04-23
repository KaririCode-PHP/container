<?php

namespace KaririCode\Container\Contracts;

interface Extension
{
    public function extend(string $abstract, callable $closure): void;

    public function applyExtensions(string $abstract, object $instance): object;
}
