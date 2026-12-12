<?php

declare(strict_types=1);

namespace KaririCode\Container\Tests\Example\Circular;

final class Second
{
    public function __construct(public First $other) {}
}
