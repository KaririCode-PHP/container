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

try {
    // Criação do ContainerManager
    $container = Container::create();
    $container->bind(InterfaceA::class, ServiceA::class);
    $bindings = $container->getBindings();

    $serviceB = $container->make(ServiceB::class);
    $serviceB->run();

} catch(Exception $err) {

    echo "Erro ao instanciar ServiceB: " . $e->getMessage();
    echo "\nStack Trace: " . $e->getTraceAsString();

}
