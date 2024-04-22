<?php

declare(strict_types=1);

namespace KaririCode\Container\Contracts;

abstract class Decorator
{
    /**
     * The component being decorated.
     *
     * @var object
     */
    protected object $component;

    /**
     * Decorates the given object.
     *
     * @param object $objectDecorated The object to be decorated.
     * @return object The decorated object.
     */
    public function decorate(object $objectDecorated): Decorator
    {
        $this->component = clone $objectDecorated;
        return $this;
    }
}
