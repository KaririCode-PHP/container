<?php

declare(strict_types=1);

namespace KaririCode\Container\Tests;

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


interface Notification
{
    public function send(): void;
}

class SMSSender implements Notification
{
    public function send(): void
    {
        echo "Mensage is showing";
    }
}
class Command
{
    public function __invoke(Notification $notifitor): void
    {
        $notifitor->send();
    }
}

// Criando o container e registrando bindings
$container = ContainerBuilder::create();
$container->bind(LoggerInterface::class, ConsoleLogger::class);

// Criando uma instância para injeção de interface
$application = $container->make(Application::class);
$application->execute();

$container->instanceStore->instance(Notification::class, new SMSSender());

$container->bind(Notification::class, SMSSender::class);
$nofiticator = $container->make(Notification::class);

$command = $container->make(Command::class);

$container->bind(Command::class, null, ['notifitor' => $nofiticator]);
$container->call($command);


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

$container->singleton(Config::class);
$config1 = $container->make(Config::class);
$config2 = $container->make(Config::class);
echo $config1 === $config2 ? "Config::class é um Singleton.\n" : "Config::class NÃO é um Singleton.\n"; // Deve mostrar que é Singleton

// Demonstrando Instance
$container->instanceStore->instance(LoggerInterface::class, new FileLogger());
$fileLogger = $container->make(LoggerInterface::class);
$fileLogger->log("Usando instância de FileLogger."); // Deve mostrar "Logging to a file: Usando instância de FileLogger."

// Demonstrando Decorator
class ServiceD
{
    public function perform(): void
    {
        echo "ServiceD está realizando uma tarefa.\n";
    }
}

class LoggingDecorator extends Decorator
{
    public function perform(): void
    {
        echo "Logging: Antes de executar.\n";
        $this->component->perform();
        echo "Logging: Depois de executar.\n";
    }
}

$container->decorate(ServiceD::class, LoggingDecorator::class);
$serviceD = $container->make(ServiceD::class);
$serviceD->perform(); // Deve mostrar "Logging: Antes de executar.", "ServiceD está realizando uma tarefa.", "Logging: Depois de executar."

// Demonstrando Alias
$container->alias(LoggerInterface::class, 'logger');
$loggerAlias = $container->make('logger');
$loggerAlias->log("Usando o alias para Logger Walmir."); // Deve mostrar "Logging to a file: Usando o alias para Logger."

// Demonstrando resolução de métodos

class Calculator
{
    public function add(int $a, int $b): int
    {
        return $a + $b;
    }
}

$calculator = $container->make(Calculator::class);
$result = $container->call([$calculator, 'add'], ['a' => 5, 'b' => 3]);
echo "O resultado da soma é: $result\n";

// Demonstrando getInstances(), getAliases(), getBindings() e getSingletons()
$instances = $container->instanceStore->getInstances();
$aliases = $container->instanceStore->getAliases();
$bindings = $container->binding->getBindings();
$singletons = $container->binding->getSingletons();

echo "Instâncias:\n";
print_r($instances);

echo "\nAliases:\n";
print_r($aliases);

echo "\nBindings:\n";
print_r($bindings);

echo "\nSingletons:\n";
print_r($singletons);
