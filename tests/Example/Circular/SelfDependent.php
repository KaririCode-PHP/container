<?php

declare(strict_types=1);

namespace KaririCode\Container\Tests\Example\Circular;

final class SelfDependent
{
    public function __construct(public SelfDependent $self) {}
}
