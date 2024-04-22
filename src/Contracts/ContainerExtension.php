<?php

namespace KaririCode\Container\Contracts;

interface ContainerExtension
{
    /**
     * Adicionar uma extensão para um abstract.
     *
     * @param string $abstract
     * @param callable $closure
     */
    public function extend(string $abstract, callable $closure): void;

    /**
     * Aplicar extensões a uma instância.
     *
     * @param string $abstract
     * @param object $instance
     * @return object
     */
    public function applyExtensions(string $abstract, object $instance): object;
}
