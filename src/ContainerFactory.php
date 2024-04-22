<?php

namespace KaririCode\Container;

use KaririCode\Container\Resolvers\DependencyResolver;

class ContainerFactory
{
    public static function create(): ContainerManager
    {
        $instanceManager = new InstanceManager();
        $bindingManager = new BindingManager();
        $resolutionManager = new ResolutionManager(
            $instanceManager,
            new ExtensionManager(),
            new DecoratorManager(),
            new DependencyResolver(),
        );

        return new ContainerManager($instanceManager, $resolutionManager, $bindingManager);
    }
}
