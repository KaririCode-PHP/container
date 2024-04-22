<?php

namespace KaririCode\Container\Contracts;

use KaririCode\Container\Contracts\Decorator;

interface ContainerDecorator
{
    /**
     * Registra um decorator para um tipo abstrato.
     *
     * @param string $abstract O tipo abstrato a ser decorado.
     * @param string|Decorator $decorator O decorator a ser registrado.
     */
    public function registerDecorator(string $abstract, string|Decorator $decorator): void;

    /**
     * Aplica os decorators a uma instância.
     *
     * @param string $abstract O tipo abstrato.
     * @param object $instance A instância a ser decorada.
     * @return object A instância decorada.
     */
    public function applyDecorators(string $abstract, object $instance): object;
}
