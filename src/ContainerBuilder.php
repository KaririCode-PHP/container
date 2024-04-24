<?php

namespace KaririCode\Container;

use KaririCode\Container\Bindings\BindingRegistry;
use KaririCode\Container\Instances\InstanceStore;
use KaririCode\Container\Resolution\Decorators\DecoratorRegistry;
use KaririCode\Container\Resolution\Resolvers\DependencyResolver;

final class ContainerBuilder
{
    public static function create(): Container
    {
        $instanceStore = new InstanceStore();
        $bindingRegistry = new BindingRegistry();
        $decoratorRegistry = new DecoratorRegistry();
        $dependencyResolver = new DependencyResolver(
            $instanceStore,
            $bindingRegistry,
            $decoratorRegistry,
        );

        return new Container(
            $instanceStore,
            $bindingRegistry,
            $decoratorRegistry,
            $dependencyResolver
        );

    }
}
