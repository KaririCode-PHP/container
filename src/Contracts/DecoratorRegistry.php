<?php

namespace KaririCode\Container\Contracts;

interface DecoratorRegistry
{
    public function registerDecorator(string $abstract, string|Decorator $decorator): void;

    public function applyDecorators(string $abstract, object $instance): object;
}
