<?php

use KaririCode\Container\ContainerBuilder;
use KaririCode\Container\Resolution\Decorators\Decorator;

require __DIR__ . "/../vendor/autoload.php";

// Demonstração de Binding e Injeção de Interface
interface LoggerInterface
{
    public function log(string $message): void;
}

class FileLogger implements LoggerInterface
{
    public function log(string $message): void
    {
        echo "Logging to a file: $message\n";
    }
}

class ConsoleLogger implements LoggerInterface
{
    public function log(string $message): void
    {
        echo "Logging to console: $message\n";
    }
}

class Application
{
    public function __construct(private LoggerInterface $logger)
    {
    }

    public function execute(): void
    {
        $this->logger->log("Application is running");
    }
}

// Criando o container e registrando bindings
$container = ContainerBuilder::create();
$container->bind(LoggerInterface::class, ConsoleLogger::class);

// Criando uma instância para injeção de interface
$application = $container->make(Application::class);
$application->execute(); // Deve mostrar "Logging to console: Application is running"

// Demonstrando Singleton
class Config
{
    public function getConfig(): array
    {
        return [
            'db_host' => 'localhost',
            'db_user' => 'root',
            'db_pass' => 'password',
        ];
    }
}

// $container->singleton(Config::class);
// $config1 = $container->make(Config::class);
// $config2 = $container->make(Config::class);

// echo $config1 === $config2 ? "Config::class é um Singleton.\n" : "Config::class NÃO é um Singleton.\n"; // Deve mostrar que é Singleton

// // Demonstrando Instance
$container->instance()->instance(LoggerInterface::class, new FileLogger());


// $fileLogger = $container->make(LoggerInterface::class);
// $fileLogger->log("Usando instância de FileLogger."); // Deve mostrar "Logging to a file: Usando instância de FileLogger."

// Demonstrando Extend
$container->extend(LoggerInterface::class, function (LoggerInterface $logger) {
    echo "Aplicando extensão.\n";
    return $logger;
});

// $container->make(LoggerInterface::class); // Deve mostrar "Aplicando extensão."

// // Demonstrando Decorator
// class ServiceD
// {
//     public function perform(): void
//     {
//         echo "ServiceD está realizando uma tarefa.\n";
//     }
// }

// class LoggingDecorator extends Decorator
// {
//     public function perform(): void
//     {
//         echo "Logging: Antes de executar.\n";
//         $this->component->perform();
//         echo "Logging: Depois de executar.\n";
//     }
// }

// $container->decorate(ServiceD::class, LoggingDecorator::class);

// $serviceD = $container->make(ServiceD::class);
// $serviceD->perform(); // Deve mostrar "Logging: Antes de executar.", "ServiceD está realizando uma tarefa.", "Logging: Depois de executar."

// // Demonstrando Alias
// $container->alias(LoggerInterface::class, 'logger');

// $loggerAlias = $container->make('logger');
// $loggerAlias->log("Usando o alias para Logger."); // Deve mostrar "Logging to a file: Usando o alias para Logger."
