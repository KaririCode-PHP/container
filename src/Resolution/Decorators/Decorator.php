<?php

namespace KaririCode\Container\Resolution\Decorators;

use KaririCode\Container\Contracts\Decorator as DecoratorContract;

abstract class Decorator implements DecoratorContract
{
    protected object $component;

    public function decorate(object $objectDecorated): Decorator
    {
        $this->component = clone $objectDecorated;
        return $this;
    }
}
