<?php

namespace KaririCode\Container;

use KaririCode\Container\Bindings\BindingRegistry;
use KaririCode\Container\Instances\InstanceStore;
use KaririCode\Container\Resolution\Decorators\DecoratorRegistry;
use KaririCode\Container\Resolution\Resolvers\DependencyInjectionResolver;

final class ContainerBuilder
{
    public static function create(): Container
    {
        $instanceStore = new InstanceStore();
        $bindingRegistry = new BindingRegistry();
        $decoratorRegistry = new DecoratorRegistry();
        $dependencyInjectionResolver = new DependencyInjectionResolver(
            $instanceStore,
            $bindingRegistry,
            $decoratorRegistry,
        );

        return new Container($dependencyInjectionResolver);
    }
}
