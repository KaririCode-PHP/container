<?php

namespace KaririCode\Container\Tests\Example\Decorators;

use KaririCode\Container\Resolution\Decorators\Decorator;
use KaririCode\Container\Tests\Example\Services\Contracts\LoggerService;

final class CustomDecorator extends Decorator
{
    public function decorate(object $objectDecorated): Decorator
    {
        parent::decorate($objectDecorated);

        $objectDecorated->isDecorated = true;

        return $this;
    }

    public function log($message, $level = 'info')
    {
        echo "Custom: ";
        $this->component->log($message, $level);
    }
}
