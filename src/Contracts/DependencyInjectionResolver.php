<?php

namespace KaririCode\Container\Contracts;

interface DependencyInjectionResolver
{
    public function make(string $abstract, array $parameters = []): object;
    public function call(callable $callable, array $parameters = []): mixed;
    public function getInstanceStore(): InstanceStore;
    public function getBindingRegistry(): BindingRegistry;
    public function getDecoratorRegistry(): DecoratorRegistry;
}
