<?php

namespace KaririCode\Container\Exceptions;

use Exception;

final class BindingRegistryException extends Exception
{
    public static function invalidAbstract(string $abstract): self
    {
        return new self("Invalid abstract name: '{$abstract}'.");
    }

    public static function nonInstantiable(string $target): self
    {
        return new self("The target [{$target}] cannot be instantiated.");
    }
}
