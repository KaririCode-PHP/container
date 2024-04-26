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
use KaririCode\Container\Helpers\ClassValidatorTrait;

/*
 * Class DecoratorRegistry
 *
 * The DecoratorRegistry class is responsible for managing decorators in the dependency injection container.
 * It allows registering and applying decorators to instances.
 */
class DecoratorRegistry implements DecoratorRegistryContract
{
    use ClassValidatorTrait;

    private array $registeredDecorators = [];

    /*
     * Registers a decorator for the given abstract.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name).
     * @param string|Decorator $decorator The decorator instance or the class name of the decorator.
     */

    public function registerDecorator(string $abstract, string|Decorator $decorator): void
    {
        $this->ensureAbstractIsValid($abstract);
        $this->ensureDecoratorIsValid($decorator, $abstract);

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
            if ($this->isClassReferenceValid($decorator)) {
                $decorator = new $decorator();
            }

            $instance = $decorator->decorate($instance);
        }

        return $instance;
    }

    private function ensureAbstractIsValid(string $abstract): void
    {
        if (empty($abstract)) {
            throw DecoratorRegistryException::invalidAbstract($abstract);
        }
    }

    private function ensureDecoratorIsValid(string|Decorator $decorator, string $abstract): void
    {
        if (!$this->isClassReferenceValid($decorator)) {
            throw DecoratorRegistryException::classDoesNotExist($decorator, $abstract);
        }

        if (!$this->isSubclassOfClass($decorator, Decorator::class)) {
            throw DecoratorRegistryException::invalidDecorator($decorator, $abstract);
        }
    }
}
