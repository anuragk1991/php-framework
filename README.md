# PHP Framework

A small educational PHP framework demonstrating a front controller, a route registry, and a lazy service container.

## Requirements

- PHP 7.4 or newer
- Composer

## Install

```bash
composer install
```

## Run the container regression tests

```bash
composer test
```

The test script uses PHP's built-in runtime and does not require PHPUnit.

## Service container

Register scalar values or lazy factories through ArrayAccess:

```php
$container['environment'] = 'development';
$container['database'] = function ($container) {
    return createDatabaseConnection($container['environment']);
};

echo $container['environment'];
$database = $container['database'];
```

Factories receive the container and are resolved lazily. Their result is cached until the entry is replaced or removed. Use `has($key)` to check registration without triggering a factory.

## Scope

This repository is a learning project, not a production-ready framework. The current router uses exact path matching and the front controller expects a web-server configuration that forwards requests to `index.php`. Configure credentials and environment-specific settings outside source control before adding database integrations.
