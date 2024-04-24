<?php

declare(strict_types=1);

namespace KaririCode\Container\Contracts;

interface BindingRegistry
{
    public function bind(string $abstract, string|callable|null $concrete = null, array $parameters = []): void;

    public function singleton(string $abstract, string|callable|null $concrete = null): void;

    public function getBinding(string $abstract): ?array;

    public function getBindings(): array;

    public function getSingletons(): array;
}
