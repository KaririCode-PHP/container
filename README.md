# KaririCode Container - A Component of the KaririCode Framework

[![en](https://img.shields.io/badge/lang-en-red.svg)](README.md)
[![pt-br](https://img.shields.io/badge/lang-pt--br-green.svg)](README.pt-br.md)

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![PHPUnit](https://img.shields.io/badge/PHPUnit-78E130?style=for-the-badge&logo=phpunit&logoColor=white)

Welcome to KaririCode Container, a component of the KaririCode Framework designed for dependency injection and component resolution in PHP 8.3. This repository provides a robust container to register bindings, apply decorators, manage aliases, and resolve dependencies.

## Table of Contents

- [Introduction](#introduction)
- [Installation](#installation)
- [Usage](#usage)
- [Development](#development)
- [Contribution](#contribution)
- [License](#license)

## Introduction

KaririCode Container is a dependency injection system for PHP 8.3. It offers a streamlined interface for managing bindings, singletons, instances, decorators, and method resolution, promoting modular and high-cohesion design.

## Installation

To install KaririCode Container, you need PHP 8.3 or later. Install via Composer:

```bash
composer require kariricode/container
```

Make sure to add the Composer autoloader to your project:

```php
require __DIR__ . '/vendor/autoload.php';
```

## Usage

### Creating a Container

You can create a container using `ContainerBuilder`:

```php
use KaririCode\Container\ContainerBuilder;

$container = ContainerBuilder::create();
```

### Bindings and Resolution

To register a binding between an abstract type and a concrete implementation:

```php
$container->bind(LoggerInterface::class, FileLogger::class);
```

To create an instance of the abstract type:

```php
$logger = $container->make(LoggerInterface::class);
```

### Singleton

To register a singleton:

```php
$container->singleton(Config::class);
```

### Instance

To store an instance directly:

```php
$container->instanceStore->instance(LoggerInterface::class, new FileLogger());
```

### Decorator

To register a decorator:

```php
$container->decorate(ServiceD::class, LoggingDecorator::class);
```

### Alias

To create an alias for a binding:

```php
$container->alias(LoggerInterface::class, 'logger');
```

### Method Resolution

To call methods or functions with dependency injection:

```php
$result = $container->call([$calculator, 'add'], ['a' => 5, 'b' => 3]);
```

### Additional Features

The container also provides methods to retrieve bindings, singletons, instances, and aliases:

```php
$instances = $container->instanceStore->getInstances();
$aliases = $container->instanceStore->getAliases();
$bindings = $container->binding->getBindings();
$singletons = $container->binding->getSingletons();
```

## Development

This package keeps no QA tools in `require-dev`. [KaririCode Devkit](https://github.com/KaririCode-PHP/devkit) (`kcode`) installs PHPUnit, PHPStan, Psalm, PHP-CS-Fixer and Rector into `.kcode/` (git-ignored) the first time a command needs them.

Install `kcode` once (PHP 8.4+):

```bash
wget https://github.com/KaririCode-PHP/devkit/releases/latest/download/kcode.phar
chmod +x kcode.phar
sudo mv kcode.phar /usr/local/bin/kcode
```

From the repository root:

```bash
composer install          # runtime dependencies only
kcode init                # generate .kcode/ and install the toolchain (first run)
kcode test                # PHPUnit (--coverage, --suite=Unit, any PHPUnit option)
kcode analyse             # PHPStan, then Psalm
kcode cs:fix              # apply the code style (--check reports only)
kcode quality             # the CI gate: cs-fixer, PHPStan, Psalm, PHPUnit
kcode quality --docker    # the same gate inside the kcode PHP container
```

Project overrides go in `devkit.php` (`kcode init --config` writes a template); run `kcode init` after editing it. `kcode clean --all` removes `.kcode/`.

## Contribution

If you'd like to contribute to this project, please follow these guidelines:

1. Fork the repository.
2. Create a branch for your feature or bug fix (`feature/branchname` or `bugfix/branchname`).
3. Submit your changes via Pull Request for review.
4. Ensure to add tests for your feature.
5. Follow the project's coding style and maintain high test coverage.

## License

This project is licensed under the [MIT License](LICENSE). Refer to the license file for more details.
