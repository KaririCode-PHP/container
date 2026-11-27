<?php

declare(strict_types=1);

use KaririCode\Container\ContainerBuilder;

require __DIR__ . "/../vendor/autoload.php";

interface Logger
{
    public function log(string $message): void;
}

class FileLogger implements Logger
{
    private string $filePath;

    public function __construct(string $filePath)
    {
        $this->filePath = $filePath;
    }

    public function log(string $message): void
    {
        echo "Logging to file: {$this->filePath} - {$message}\n";
    }
}

$container = ContainerBuilder::create();
$container->bind(Logger::class, FileLogger::class, ['filePath' => '/tmp/logs.txt']);
$container->alias(Logger::class, 'logger');

$logger = $container->make('logger');
$logger->log("This is a test message.");

class LogCommand
{
    public function __invoke(Logger $logger): void
    {
        $logger->log("Logging from LogCommand.");
    }
}

$logCommand = $container->make(LogCommand::class);
$logCommand($logger);
