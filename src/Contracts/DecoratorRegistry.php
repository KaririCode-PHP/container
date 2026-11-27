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
 * Interface DecoratorRegistry
 *
 * The DecoratorRegistry interface defines the contract for managing decorators in the dependency injection container.
 */
interface DecoratorRegistry
{
    /**
     * Registers a decorator for the given abstract.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name).
     * @param string|Decorator $decorator The decorator instance or the class name of the decorator.
     */
    public function registerDecorator(string $abstract, string|Decorator $decorator): void;

    /**
     * Applies the registered decorators to the given instance.
     *
     * @param string $abstract The abstract identifier (e.g., interface or abstract class name).
     * @param object $instance The instance to be decorated.
     * @return object The decorated instance.
     */
    public function applyDecorators(string $abstract, object $instance): object;
}
