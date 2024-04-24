<?php

namespace KaririCode\Container\Contracts;

interface InstanceStore
{
    public function instance(string $abstract, object $instance): void;

    public function alias(string $abstract, string $alias): void;

    public function getInstance(string $abstract): ?object;

    public function getAlias(string $alias): ?string;

    public function getInstances(): array;

    public function getAliases(): array;
}
