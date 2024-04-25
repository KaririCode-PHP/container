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

namespace KaririCode\Container\Resolution\Decorators;

use KaririCode\Container\Contracts\Decorator;
use KaririCode\Container\Contracts\DecoratorRegistry as DecoratorRegistryContract;
use KaririCode\Container\Exceptions\DecoratorRegistryException;

/*
 * Class DecoratorRegistry
 *
 * The DecoratorRegistry class is responsible for managing decorators in the dependency injection container.
 * It allows registering and applying decorators to instances.
 */
class DecoratorRegistry implements DecoratorRegistryContract
{
    /*
     * @var array An associative array of abstracts and their registered decorators.
     */
    private array $registeredDecorators = [];


    /*
     * Registers a decorator for the given abstract.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name).
     * @param string|Decorator $decorator The decorator instance or the class name of the decorator.
     */

    public function registerDecorator(string $abstract, string|Decorator $decorator): void
    {
        if (!isset($this->registeredDecorators[$abstract])) {
            $this->registeredDecorators[$abstract] = [];
        }

        $this->registeredDecorators[$abstract][] = $decorator;
    }


    /*
     * Applies the registered decorators to the given instance.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name).
     * @param object $instance The instance to be decorated.
     * @return object The decorated instance.
     * @throws DecoratorRegistryException If an invalid decorator is registered for the abstract.
     */
    public function applyDecorators(string $abstract, object $instance): object
    {
        if (!isset($this->registeredDecorators[$abstract])) {
            return $instance;
        }

        foreach ($this->registeredDecorators[$abstract] as $decorator) {
            if (is_string($decorator)) {
                $decorator = new $decorator();
            }

            if (!$decorator instanceof Decorator) {
                throw DecoratorRegistryException::invalidDecorator($decorator, $abstract);
            }

            $instance = $decorator->decorate($instance);
        }

        return $instance;
    }
}
