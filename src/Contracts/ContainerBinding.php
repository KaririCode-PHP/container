<?php

declare(strict_types=1);

namespace KaririCode\Container\Contracts;

interface ContainerBinding
{
    /**
     * Register a binding with the container.
     *
     * @template T
     * @param class-string<T> $abstract
     * @param null|class-string<T>|callable(): T $concrete
     * @param array $parameters
     * @return void
     */
    public function bind(string $abstract, string|callable|null $concrete = null, array $parameters = []): void;

    /**
     * Register a shared binding in the container.
     *
     * @template T
     * @param class-string<T> $abstract
     * @param null|class-string<T>|callable(): T $concrete
     * @return void
     */
    public function singleton(string $abstract, string|callable|null $concrete = null): void;
}
