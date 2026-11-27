<?php

declare(strict_types=1);

use KaririCode\Container\ContainerBuilder;

require __DIR__ . "/../vendor/autoload.php";


interface EmailSenderInterface
{
    public function send(string $recipient, string $subject, string $body): bool;
}

// Função anônima para criar a implementação concreta
$container = ContainerBuilder::create();
$container->bind(EmailSenderInterface::class, function () {
    return new class () implements EmailSenderInterface {
        public function send(string $recipient, string $subject, string $body): bool
        {
            // Lógica para enviar o e-mail
            echo "Enviando e-mail para $recipient com assunto '$subject' e corpo '$body'\n";

            return true;
        }
    };
});

// Obtendo a instância do EmailSenderInterface a partir do contêiner
$emailSender = $container->make(EmailSenderInterface::class);
$emailSender->send('exemplo@example.com', 'Assunto do e-mail', 'Corpo do e-mail');
