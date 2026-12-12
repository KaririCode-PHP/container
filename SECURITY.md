# Security Policy

Report a vulnerability privately through
[GitHub security advisories](https://github.com/KaririCode-PHP/container/security/advisories/new),
not in a public issue. Include the affected version, a description and, if
possible, a reproduction.

**Supported versions:** the latest release of the current major version.

Security-relevant behaviour:

- **Class names.** The container instantiates the classes you bind, and
  resolves constructor parameters by reflection. A class name or service id
  taken from user input lets that input choose what runs: bind and resolve
  only names from your own code or configuration.
- **Closures.** A closure binding runs with the container's privileges;
  binding checks only that the classes and interfaces its parameters
  declare exist.
- **Decorators.** A decorator wraps every instance of the service it is
  registered for; register only decorators from your own code.

ASVS 5.0 level 1 is declared in `composer.json`; the behaviour above maps to
V1 (injection: no dynamic class names from input) and V15 (secure coding of
dependencies). Quality status: the CI gates of each release.
