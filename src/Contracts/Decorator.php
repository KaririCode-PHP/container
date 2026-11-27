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

namespace KaririCode\Container\Contracts;

/**
 * Interface Decorator
 *
 * The Decorator interface defines the contract for decorators in the dependency injection container.
 * Decorators are used to wrap objects with additional functionality.
 */
interface Decorator
{
    /**
     * Decorates the given object with additional functionality.
     *
     * @param object $objectDecorated The object to be decorated.
     * @return object The decorated object.
     */
    public function decorate(object $objectDecorated): object;
}
