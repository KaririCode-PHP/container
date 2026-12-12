<?php

declare(strict_types=1);

namespace KaririCode\Container\Tests\Example\Circular;

final class First
{
    public function __construct(public Second $other) {}
}
