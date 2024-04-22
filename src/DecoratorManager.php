<?php

namespace KaririCode\Container;

use KaririCode\Container\Contracts\ContainerDecorator;
use KaririCode\Container\Contracts\Decorator;
use KaririCode\Container\Exceptions\DecoratorResolutionException;

class DecoratorManager implements ContainerDecorator
{
    private array $registeredDecorators = [];

    public function registerDecorator(string $abstract, string|Decorator $decorator): void
    {
        if (!isset($this->registeredDecorators[$abstract])) {
            $this->registeredDecorators[$abstract] = [];
        }
        $this->registeredDecorators[$abstract][] = $decorator;
    }

    /**
        * Apply registered decorators to an object.
        *
        * @param string $abstract The abstract type to be decorated.
        * @param object $object The object to be decorated.
        * @return object The decorated object.
        */
    public function applyDecorators(string $abstract, object $object): object
    {
        if (!isset($this->registeredDecorators[$abstract])) {
            return $object; // No decorators to apply
        }

        foreach ($this->registeredDecorators[$abstract] as $decorator) {
            if (is_string($decorator)) {
                // If the decorator is a string, instantiate it
                $decorator = new $decorator();
            }

            if (!$decorator instanceof Decorator) {
                throw DecoratorResolutionException::invalidDecorator($decorator, $abstract);
            }

            $object = $decorator->decorate($object);
        }

        return $object;
    }
}
