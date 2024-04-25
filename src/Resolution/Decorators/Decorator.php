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

use KaririCode\Container\Contracts\Decorator as DecoratorContract;

/*
 * Abstract Class Decorator
 *
 * The Decorator abstract class provides a base implementation for decorators in the dependency injection container.
 * Decorators are used to wrap objects with additional functionality.
 */
abstract class Decorator implements DecoratorContract
{
    /*
     * @var object The decorated object.
     */
    protected object $component;

    /*
     * Decorates the given object with additional functionality.
     *
     * @param object $objectDecorated The object to be decorated.
     *
     * @return Decorator The decorator instance with the decorated object.
     */
    public function decorate(object $objectDecorated): Decorator
    {
        $this->component = clone $objectDecorated;
        return $this;
    }
}
