<?php

namespace KaririCode\Container;

use KaririCode\Container\Resolvers\DependencyResolver;

class Container
{
    public static function create(): ContainerManager
    {
        $instanceManager = new InstanceManager();
        $bindingManager = new BindingManager();
        $resolutionManager = new ResolutionManager(
            $instanceManager,
            new ExtensionManager(),
            new DecoratorManager(),
            new DependencyResolver($bindingManager),
        );

        return new ContainerManager($instanceManager, $resolutionManager, $bindingManager);
    }
}
