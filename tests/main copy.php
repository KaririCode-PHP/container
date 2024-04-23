<?php

use KaririCode\Container\Container;

require __DIR__ . "/../vendor/autoload.php";

interface InterfaceA
{
    public function execute(): void;
}
class ServiceA implements InterfaceA
{
    public function execute(): void
    {
        echo "ServiceA is executing.\n";
    }
}

class ServiceB
{
    public function __construct(private InterfaceA $serviceA)
    {
    }

    public function run()
    {
        echo "ServiceB is running.\n";
        $this->serviceA->execute();
    }
}

class ServiceC
{
    public function run()
    {
        echo "ServiceC is running.\n";
    }
}

try {
    // Criação do ContainerManager
    $container = Container::create();

    // Registrando bindings no container
    $container->bind(InterfaceA::class, ServiceA::class);
    // $container->bind(ServiceB::class, function () use ($container) {
    //     return new ServiceB($container->make(ServiceA::class));
    // });
    // $container->bind(ServiceC::class);

    // // Registrando um singleton
    $container->singleton(ServiceC::class);

    // $container->singleton(ServiceC::class);


    // // Criando instâncias e chamando métodos
    $serviceA = $container->make(ServiceA::class);
    $serviceB = $container->make(ServiceB::class);
    $serviceC = $container->make(ServiceC::class);

    // // Executando métodos para demonstrar uso do container
    $serviceA->execute(); // Output: "ServiceA is executing."
    $serviceB->run(); // Output: "ServiceB is running." e "ServiceA is executing."
    $serviceC->run(); // Output: "ServiceC is running."

    // // Demonstrando aliases
    // $container->alias(ServiceC::class, 'service-c-alias');

    // // Resolvendo com alias
    // $serviceCFromAlias = $container->make('service-c-alias');
    // $serviceCFromAlias->run(); // Output: "ServiceC is running
} catch(Exception $err) {
    echo $err->getMessage();
}
