# KaririCode Modular Container

[![CI](https://github.com/KaririCode-PHP/container/actions/workflows/ci.yml/badge.svg)](https://github.com/KaririCode-PHP/container/actions/workflows/ci.yml)
[![PHP](https://img.shields.io/badge/PHP-%5E8.3-777BB4)](composer.json)
[![License](https://img.shields.io/badge/license-MIT-green)](LICENSE)

Contêiner de injeção de dependência com bindings, singletons, instâncias, decoradores, aliases e resolução de métodos.

Bem-vindo ao KaririCode Container, um componente do KaririCode Framework para gerenciamento de injeção de dependência e resolução de componentes em PHP 8.3. Este repositório fornece um contêiner robusto para registrar bindings, aplicar decorators, gerenciar aliases e resolver dependências.

[English](README.md)

## Sumário

- [Visão geral](#visão-geral)
- [Requisitos](#requisitos)
- [Instalação](#instalação)
- [Uso](#uso)
- [Desenvolvimento](#desenvolvimento)
- [Segurança](#segurança)
- [Contribuição](#contribuição)
- [Licença](#licença)

## Visão geral

O KaririCode Container é um sistema de injeção de dependência para PHP 8.3. Ele fornece uma interface simplificada para gerenciar bindings, singletons, instâncias, decorators e resolução de métodos, facilitando o design modular e de alta coesão.

## Requisitos

- PHP ^8.3

## Instalação

O pacote não está no Packagist. Acrescente o repositório ao `composer.json` e
depois o requeira:

```json
"repositories": [
    {"type": "vcs", "url": "https://github.com/KaririCode-PHP/container"}
]
```

```bash
composer require kariricode/modular-container:dev-main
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
// illustrative — needs the setup of your application
$container->bind(LoggerInterface::class, FileLogger::class);
```

Para criar uma instância do tipo abstrato:

```php
// illustrative — needs the setup of your application
$logger = $container->make(LoggerInterface::class);
```

### Singleton

Para registrar um singleton:

```php
// illustrative — needs the setup of your application
$container->singleton(Config::class);
```

### Instância

Para armazenar uma instância diretamente:

```php
// illustrative — a fragment of a larger file
$container->instanceStore->instance(LoggerInterface::class, novo FileLogger());
```

### Decorador

Para registrar um decorador:

```php
// illustrative — needs the setup of your application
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
// illustrative — $calculator comes from your application or an earlier example
$result = $container->call([$calculator, 'add'], ['a' => 5, 'b' => 3]);
```

### Recursos Adicionais

O contêiner também oferece métodos para obter bindings, singletons, instâncias e aliases:

```php
// illustrative — needs the setup of your application
$instances = $container->instanceStore->getInstances();
$aliases = $container->instanceStore->getAliases();
$bindings = $container->binding->getBindings();
$singletons = $container.binding->getSingletons();
```

## Desenvolvimento

Este pacote não mantém ferramentas de QA no `require-dev`. O [KaririCode Devkit](https://github.com/KaririCode-PHP/devkit) (`kcode`) instala PHPUnit, PHPStan, Psalm, PHP-CS-Fixer e Rector em `.kcode/` (ignorado pelo git) na primeira vez que um comando precisa deles.

Instale o `kcode` uma vez (PHP 8.4+):

```bash
wget https://github.com/KaririCode-PHP/devkit/releases/download/v1.3.1/kcode.phar
chmod +x kcode.phar
sudo mv kcode.phar /usr/local/bin/kcode
```

Na raiz do repositório:

```bash
composer install          # só as dependências de runtime
kcode init                # gera .kcode/ e instala o toolchain (primeira vez)
kcode test                # PHPUnit (--coverage, --suite=Unit, qualquer opção do PHPUnit)
kcode analyse             # PHPStan e depois Psalm
kcode cs:fix              # aplica o estilo de código (--check só relata)
kcode quality             # o gate do CI: cs-fixer, PHPStan, Psalm, PHPUnit
kcode quality --docker    # o mesmo gate dentro do container PHP do kcode
```

Ajustes do projeto ficam em `devkit.php` (`kcode init --config` gera um modelo); rode `kcode init` depois de editá-lo. `kcode clean --all` remove `.kcode/`.

## Segurança

Relate vulnerabilidades em particular pelos
[avisos de segurança do GitHub](https://github.com/KaririCode-PHP/container/security/advisories/new);
não abra issue pública.

## Contribuição

Se deseja contribuir para este projeto, siga estas diretrizes:

1. Faça um fork do repositório.
2. Crie um branch para a sua funcionalidade ou correção de bug (`feature/nomedabranch` ou `bugfix/nomedabranch`).
3. Envie suas alterações via Pull Request para revisão.
4. Certifique-se de adicionar testes para a sua funcionalidade.
5. Siga o estilo de codificação do projeto e mantenha alta cobertura de testes.

Dúvidas e relatos de bugs vão para as
[issues do GitHub](https://github.com/KaririCode-PHP/container/issues).

## Licença

[MIT](LICENSE) © Kariri PHP Framework
