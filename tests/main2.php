<?php

declare(strict_types=1);

use KaririCode\Container\ContainerBuilder;

require __DIR__ . "/../vendor/autoload.php";

interface Notification
{
    public function send(): void;
}

class SMSSender implements Notification
{
    public function send(): void
    {
        echo "Message sent successfully";
    }
}

final class Command
{
    public function __invoke(Notification $notifitor): void
    {
        $notifitor->send();
    }
}

$container = ContainerBuilder::create();
$container->bind(Notification::class, SMSSender::class);
$container->alias(Notification::class, 'notificator');

$command = $container->make(Command::class);
$command($container->make('notificator'));
