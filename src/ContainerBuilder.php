<?php

declare(strict_types=1);
/*
 * This file is part of the KaririCode Framework.
 *
 * @author Walmir Silva <community@kariricode.club>
 * @link https://kariricode.org/
 *
 * @since 1.0.0
 */

namespace KaririCode\Container;

use KaririCode\Container\Bindings\BindingRegistry;
use KaririCode\Container\Instances\InstanceStore;
use KaririCode\Container\Resolution\Decorators\DecoratorRegistry;
use KaririCode\Container\Resolution\Resolvers\DependencyInjectionResolver;

/*
 * Class ContainerBuilder
 *
 * The ContainerBuilder class provides a static method for creating a new instance of the Container.
 */
final class ContainerBuilder
{
    /*
     * Creates a new instance of the Container.
     *
     * @return Container The created Container instance.
     */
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
