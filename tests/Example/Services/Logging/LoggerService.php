<?php

declare(strict_types=1);

namespace KaririCode\Container\Tests\Example\Services\Logging;

use KaririCode\Container\Tests\Example\Services\Contracts\LoggerService as LoggerServiceContract;

class LoggerService implements LoggerServiceContract
{
    public bool $isDecorated = false;

    public function log(string $message, string $level = 'info'): void
    {
        echo "[{$level}] {$message}\n";
    }
}
