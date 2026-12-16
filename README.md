# KaririCode Modular Container

[![CI](https://github.com/KaririCode-PHP/container/actions/workflows/ci.yml/badge.svg)](https://github.com/KaririCode-PHP/container/actions/workflows/ci.yml)
[![PHP](https://img.shields.io/badge/PHP-%5E8.3-777BB4)](composer.json)
[![License](https://img.shields.io/badge/license-MIT-green)](LICENSE)

Dependency injection container with bindings, singletons, instances, decorators, aliases and method resolution.

Welcome to KaririCode Container, a component of the KaririCode Framework designed for dependency injection and component resolution in PHP 8.3. This repository provides a robust container to register bindings, apply decorators, manage aliases, and resolve dependencies.

[Português](README.pt-br.md)

## Contents

- [Overview](#overview)
- [Requirements](#requirements)
- [Installation](#installation)
- [Usage](#usage)
- [Limits](#limits)
- [Conformance](#conformance)
- [Compatibility](#compatibility)
- [Development](#development)
- [Documentation](#documentation)
- [Security](#security)
- [Contributing](#contributing)
- [License](#license)

## Overview

KaririCode Container is a dependency injection system for PHP 8.3. It offers a streamlined interface for managing bindings, singletons, instances, decorators, and method resolution, promoting modular and high-cohesion design.

## Requirements

- PHP ^8.3

## Installation

The package is not on Packagist. Add the repository to `composer.json`, then
require it:

```json
"repositories": [
    {"type": "vcs", "url": "https://github.com/KaririCode-PHP/container"}
]
```

```bash
composer require kariricode/modular-container:dev-main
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
// illustrative — needs the setup of your application
$container->bind(LoggerInterface::class, FileLogger::class);
```

To create an instance of the abstract type:

```php
// illustrative — needs the setup of your application
$logger = $container->make(LoggerInterface::class);
```

### Singleton

To register a singleton:

```php
// illustrative — needs the setup of your application
$container->singleton(Config::class);
```

### Instance

To store an instance directly:

```php
// illustrative — FileLogger is a class of your application
$container->instanceStore->instance(LoggerInterface::class, new FileLogger());
```

### Decorator

To register a decorator:

```php
// illustrative — needs the setup of your application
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
// illustrative — $calculator comes from your application or an earlier example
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

## Limits

- Autowiring resolves parameters typed with one class or interface: union and intersection types, and scalars without a given value or a default, fail with `DependencyInjectionResolverException`.
- It does not implement PSR-11: the package depends on nothing, and `psr/container` consumers need an adapter.
- Every resolution uses reflection; there is no compiled container.

## Conformance

This revision declares KaririCode Specification 4.6.0, ARFA 1.3 level 1 and ASVS 5.0 level 1 (`composer.json`, `extra.kariricode`). Its quality record, measured on the CI run of the revision, is [QD-V460-COMPLIANCE](docs/quality/QD-V460-COMPLIANCE.md).

## Compatibility

The 11 public types tagged `@api` are covered: within a major version, a release does not remove or rename a type, a public method, a public property, a constant or an enum case, and does not change a signature in a way that breaks a caller (KaririCode Specification 4.6 §32.3). The 6 types tagged `@internal` are implementation: other packages do not use them, and they may change in any release. Message texts, performance and cache or serialized formats are not part of the promise.

## Development

This package keeps no QA tools in `require-dev`. [KaririCode Devkit](https://github.com/KaririCode-PHP/devkit) (`kcode`) installs PHPUnit, PHPStan, Psalm, PHP-CS-Fixer and Rector into `.kcode/` (git-ignored) the first time a command needs them.

Install `kcode` once (PHP 8.4+):

```bash
wget https://github.com/KaririCode-PHP/devkit/releases/download/v1.3.1/kcode.phar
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

## Documentation

- [QD-V460-COMPLIANCE: kariricode/container](docs/quality/QD-V460-COMPLIANCE.md): the gates of Specification 4.6.0, measured in CI.

## Security

Report a vulnerability privately through
[GitHub security advisories](https://github.com/KaririCode-PHP/container/security/advisories/new);
please do not open a public issue.

## Contributing

If you'd like to contribute to this project, please follow these guidelines:

1. Fork the repository.
2. Create a branch for your feature or bug fix (`feature/branchname` or `bugfix/branchname`).
3. Submit your changes via Pull Request for review.
4. Ensure to add tests for your feature.
5. Follow the project's coding style and maintain high test coverage.

Questions and bug reports go to
[GitHub issues](https://github.com/KaririCode-PHP/container/issues).

## License

[MIT](https://github.com/KaririCode-PHP/devkit/blob/main/LICENSE) © Walmir Silva / KaririCode Framework
