<?php

declare(strict_types=1);

namespace KaririCode\Container\Tests\Example\Services\Contracts;

interface LoggerService
{
    public function log(string $message, string $level = 'info'): void;
}
