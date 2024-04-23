<?php

use KaririCode\Container\ContainerBuilder;
use KaririCode\Container\Resolution\Decorators\Decorator;

require __DIR__ . "/../vendor/autoload.php";

// Classe para ser decorada
class ServiceD
{
    public function perform(): void
    {
        echo "ServiceD está realizando uma tarefa.\n";
    }
}

// Implementação do Decorator para adicionar comportamento extra
class LoggingDecorator extends Decorator
{
    public function perform(): void
    {
        echo "Logging: Antes de executar.\n";
        $this->component->perform();
        echo "Logging: Depois de executar.\n";
    }
}

$container = ContainerBuilder::create();
// Registrando o Decorator para ServiceD
$container->decorate(ServiceD::class, LoggingDecorator::class);

// Registrando a classe ServiceD no container
$container->bind(ServiceD::class);

// Resolvendo a instância com o decorator aplicado automaticamente
$serviceD = $container->make(ServiceD::class);

// Verificando o efeito do decorator
$serviceD->perform(); // Saída esperada: "Logging: Antes de executar.", "ServiceD está realizando uma tarefa.", "Logging: Depois de executar."
