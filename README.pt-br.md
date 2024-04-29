# KaririCode Container - Um Componente do KaririCode Framework

[![en](https://img.shields.io/badge/lang-en-red.svg)](README.md)
[![pt-br](https://img.shields.io/badge/lang-pt--br-green.svg)](README.pt-br.md)

![Docker](https://img.shields.io/badge/Docker-2496ED?style=for-the-badge&logo=docker&logoColor=white)
![Makefile](https://img.shields.io/badge/Makefile-1D1D1D?style=for-the-badge&logo=gnu&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![PHPUnit](https://img.shields.io/badge/PHPUnit-78E130?style=for-the-badge&logo=phpunit&logoColor=white)

Bem-vindo ao KaririCode Container, um componente do KaririCode Framework para gerenciamento de injeção de dependência e resolução de componentes em PHP 8.3. Este repositório fornece um contêiner robusto para registrar bindings, aplicar decorators, gerenciar aliases e resolver dependências.

## Índice

- [Introdução](#introdução)
- [Instalação](#instalação)
- [Uso](#uso)
- [Contribuição](#contribuição)
- [Licença](#licença)

## Introdução

O KaririCode Container é um sistema de injeção de dependência para PHP 8.3. Ele fornece uma interface simplificada para gerenciar bindings, singletons, instâncias, decorators e resolução de métodos, facilitando o design modular e de alta coesão.

## Instalação

Para instalar o KaririCode Container, você precisa do PHP 8.3 ou superior. Instale via Composer:

```bash
composer require kariricode/container
```

Certifique-se de adicionar o autoloader do Composer ao seu projeto:

```php
require __DIR__ . '/vendor/autoload.php';
```

## Uso

### Criando um Contêiner

Você pode criar um contêiner usando o `ContainerBuilder`:

```php
use KaririCode\Container\ContainerBuilder;

$container = ContainerBuilder::create();
```

### Bindings e Resolução

Para registrar um binding entre um tipo abstrato e um concreto:

```php
$container->bind(LoggerInterface::class, FileLogger::class);
```

Para criar uma instância do tipo abstrato:

```php
$logger = $container->make(LoggerInterface::class);
```

### Singleton

Para registrar um singleton:

```php
$container->singleton(Config::class);
```

### Instância

Para armazenar uma instância diretamente:

```php
$container->instanceStore->instance(LoggerInterface::class, novo FileLogger());
```

### Decorador

Para registrar um decorador:

```php
$container->decorate(ServiceD::class, LoggingDecorator::class);
```

### Aliases

Para criar um alias para um binding:

```php
$container->alias(LoggerInterface::class, 'logger');
```

### Resolução de Métodos

Para chamar métodos ou funções com injeção de dependência:

```php
$result = $container->call([$calculator, 'add'], ['a' => 5, 'b' => 3]);
```

### Recursos Adicionais

O contêiner também oferece métodos para obter bindings, singletons, instâncias e aliases:

```php
$instances = $container->instanceStore->getInstances();
$aliases = $container->instanceStore->getAliases();
$bindings = $container->binding->getBindings();
$singletons = $container.binding->getSingletons();
```

## Contribuição

Se deseja contribuir para este projeto, siga estas diretrizes:

1. Faça um fork do repositório.
2. Crie um branch para a sua funcionalidade ou correção de bug (`feature/nomedabranch` ou `bugfix/nomedabranch`).
3. Envie suas alterações via Pull Request para revisão.
4. Certifique-se de adicionar testes para a sua funcionalidade.
5. Siga o estilo de codificação do projeto e mantenha alta cobertura de testes.

## Licença

Este projeto está licenciado sob a [Licença MIT](LICENSE). Consulte o arquivo de licença para mais detalhes.
