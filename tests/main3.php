<?php

use KaririCode\Container\ContainerFactory;

require __DIR__ . "/../vendor/autoload.php";

// Classe para uso como Singleton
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

// Classe que depende de um Singleton
class ServiceE
{
    public function __construct(private Config $config)
    {
    }

    public function start(): void
    {
        $config = $this->config->getConfig();
        echo "Conectando ao banco de dados em " . $config['db_host'] . ".\n";
    }
}

// Criação do ContainerManager
$container = ContainerFactory::create();

// Registrando um Singleton
$container->singleton(Config::class);

// Criando instância de ServiceE
$serviceE = $container->make(ServiceE::class);
$serviceE->start(); // Output: "Conectando ao banco de dados em localhost."

// Verificando se o Singleton é o mesmo objeto
$config1 = $container->make(Config::class);
$config2 = $container->make(Config::class);

var_dump($config1 == $config2); // Output: bool(true)
