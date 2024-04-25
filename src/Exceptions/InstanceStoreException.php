<?php

declare(strict_types=1);

namespace KaririCode\Container\Exceptions;

use Exception;

final class InstanceStoreException extends Exception
{
    public static function invalidAbstract(string $abstract): self
    {
        return new self("Invalid abstract: {$abstract}");
    }

    public static function instanceAlreadyExists(string $abstract): self
    {
        return new self("Instance [{$abstract}] already exists.");
    }

    public static function invalidAlias(string $alias): self
    {
        return new self("Invalid alias: {$alias}");
    }

    public static function aliasAlreadyExists(string $alias): self
    {
        return new self("Alias [{$alias}] already exists.");
    }
}
