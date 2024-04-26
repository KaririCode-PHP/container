<?php

namespace KaririCode\Container\Tests\Example\Decorators;

use KaririCode\Container\Contracts\Decorator as DecoratorContract;
use KaririCode\Container\Resolution\Decorators\Decorator;

final class CustomDecorator extends Decorator
{
    public function decorate(object $objectDecorated): Decorator
    {
        parent::decorate($objectDecorated);
        return $this;
    }
}
