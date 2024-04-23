<?php

namespace KaririCode\Container;

use KaririCode\Container\Bindings\BindingManager;
use KaririCode\Container\Instances\InstanceManager;
use KaririCode\Container\Resolution\Decorators\DecoratorManager;
use KaririCode\Container\Resolution\DependencyResolver;
use KaririCode\Container\Resolution\Extensions\ExtensionManager;
use KaririCode\Container\Resolution\ResolutionManager;

final class ContainerBuilder
{
    public static function create(): Container
    {
        $instanceManager = new InstanceManager();
        $extensionManager = new ExtensionManager();
        $decoratorManager = new DecoratorManager();
        $bindingManager = new BindingManager();

        $resolutionManager = new ResolutionManager(
            $instanceManager,
            $extensionManager,
            $decoratorManager,
            new DependencyResolver($bindingManager)
        );


        return new Container(
            $bindingManager,
            $instanceManager,
            $extensionManager,
            $decoratorManager,
            $resolutionManager
        );
    }
}
