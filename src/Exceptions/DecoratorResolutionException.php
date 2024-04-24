<?php

namespace KaririCode\Container\Exceptions;

use Exception;
use KaririCode\Container\Contracts\Decorator;

final class DecoratorResolutionException extends Exception
{
    public static function invalidDecorator(Decorator $decorator, string $abstract): self
    {
        $decoratorClass = is_object($decorator) ? get_class($decorator) : $decorator;
        return new self("Invalid decorator [$decoratorClass] for type [$abstract]");
    }
}
