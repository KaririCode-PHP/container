<?php

declare(strict_types=1);

namespace KaririCode\Container\Contracts;

interface ContainerInstance
{
    /**
     * Register an existing instance as a shared instance in the container.
     *
     * @template T
     * @param class-string<T> $abstract
     * @param T $instance
     * @return void
     */
    public function instance(string $abstract, object $instance): void;

    /**
     * Register an alias for an abstract.
     *
     * @param string $abstract
     * @param string $alias
     * @return void
     */
    public function alias(string $abstract, string $alias): void;
}
