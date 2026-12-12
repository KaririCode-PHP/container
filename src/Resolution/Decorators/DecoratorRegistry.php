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

/**
 * Class DecoratorRegistry
 *
 * The DecoratorRegistry class is responsible for managing decorators in the dependency injection container.
 * It allows registering and applying decorators to instances.
 *
 * @api
 */
class DecoratorRegistry implements DecoratorRegistryContract
{
    use ClassValidatorTrait;

    /** @var array<string, list<class-string<Decorator>|Decorator>> */
    private array $registeredDecorators = [];

    /**
     * Registers a decorator for the given abstract.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name).
     * @param string|Decorator $decorator The decorator instance or the class name of the decorator.
     */
    #[\Override]
    public function registerDecorator(string $abstract, string|Decorator $decorator): void
    {
        $this->ensureAbstractIsValid($abstract);

        $this->registeredDecorators[$abstract][] = $this->validDecorator($decorator, $abstract);
    }

    /**
     * Applies the registered decorators to the given instance.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name).
     * @param object $instance The instance to be decorated.
     * @return object The decorated instance.
     * @throws DecoratorRegistryException If an invalid decorator is registered for the abstract.
     */
    #[\Override]
    public function applyDecorators(string $abstract, object $instance): object
    {
        if (! isset($this->registeredDecorators[$abstract])) {
            return $instance;
        }

        foreach ($this->registeredDecorators[$abstract] as $decorator) {
            if (\is_string($decorator)) {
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

    /**
     * A decorator instance is taken as it is; a class name must name a class
     * that implements Decorator. Validating an instance as a class name threw a
     * TypeError under strict types.
     *
     * @return class-string<Decorator>|Decorator
     */
    private function validDecorator(string|Decorator $decorator, string $abstract): string|Decorator
    {
        if ($decorator instanceof Decorator) {
            return $decorator;
        }

        if (! $this->isClassReferenceValid($decorator)) {
            throw DecoratorRegistryException::classDoesNotExist($decorator);
        }

        if (! is_subclass_of($decorator, Decorator::class)) {
            throw DecoratorRegistryException::invalidDecorator($decorator, $abstract);
        }

        return $decorator;
    }
}
