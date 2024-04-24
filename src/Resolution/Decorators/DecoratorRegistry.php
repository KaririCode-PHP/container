<?php

namespace KaririCode\Container\Resolution\Decorators;

use KaririCode\Container\Contracts\Decorator;
use KaririCode\Container\Contracts\DecoratorRegistry as DecoratorRegistryContract;
use KaririCode\Container\Exceptions\DecoratorResolutionException;

class DecoratorRegistry implements DecoratorRegistryContract
{
    /** @var array<string, array<string|Decorator>> */
    private array $registeredDecorators = [];

    public function registerDecorator(string $abstract, string|Decorator $decorator): void
    {
        if (!isset($this->registeredDecorators[$abstract])) {
            $this->registeredDecorators[$abstract] = [];
        }

        $this->registeredDecorators[$abstract][] = $decorator;
    }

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
                throw DecoratorResolutionException::invalidDecorator($decorator, $abstract);
            }

            $instance = $decorator->decorate($instance);
        }

        return $instance;
    }
}
