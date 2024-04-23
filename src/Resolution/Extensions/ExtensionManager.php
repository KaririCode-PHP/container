<?php

namespace KaririCode\Container\Resolution\Extensions;

use KaririCode\Container\Contracts\Extension;

final class ExtensionManager implements Extension
{
    /** @var array<string, array<callable>> */
    private array $extendedBindings = [];

    public function extend(string $abstract, callable $closure): void
    {
        if (!isset($this->extendedBindings[$abstract])) {
            $this->extendedBindings[$abstract] = [];
        }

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
