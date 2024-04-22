<?php

declare(strict_types=1);

namespace KaririCode\Container\Contracts;

interface ContainerResolution
{
    /**
     * Resolve a component instance from the container.
     *
     * @template T
     * @param class-string<T>|callable(): T $abstract
     * @param array $parameters
     * @return T
     */
    public function make(string|callable $abstract, array $parameters = []): object;

    /**
     * Call a callable with the container's resolved dependencies.
     *
     * @param callable $callable
     * @param array $parameters
     * @return mixed
     */
    public function call(callable $callable, array $parameters = []): mixed;

    /**
     * Extend a bound abstract in the container.
     *
     * @param string $abstract
     * @param callable $closure
     * @return void
     */
    public function extend(string $abstract, callable $closure): void;

    /**
     * Registra um decorator para um tipo específico.
     *
     * @param string $abstract O tipo a ser decorado.
     * @param string|Decorator $decorator O decorator a ser registrado.
     */
    public function decorate(string $abstract, string|Decorator $decorator): void;
}
