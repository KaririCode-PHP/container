<?php

namespace KaririCode\Container;

use KaririCode\Container\Contracts\ContainerExtension;

final class ExtensionManager implements ContainerExtension
{
    private array $extendedBindings = [];

    public function extend(string $abstract, callable $closure): void
    {
        $this->extendedBindings[$abstract][] = $closure;
    }

    public function applyExtensions(string $abstract, object $instance): object
    {
        if (isset($this->extendedBindings[$abstract])) {
            foreach ($this->extendedBindings[$abstract] as $extender) {
                $instance = $extender($instance);
            }
        }
        return $instance;
    }
}
