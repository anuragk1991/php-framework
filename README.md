# PHP Framework

A small educational PHP framework demonstrating a front controller, a route registry, and a lazy service container.

## Requirements

- PHP 7.4 or newer
- Composer

## Install

```bash
composer install
```

## Run the regression tests

```bash
composer test
```

The test script uses PHP's built-in runtime and does not require PHPUnit.

## Routing

The router supports literal path segments and named parameters. Parameter names must start with a letter or underscore and may contain letters, digits, and underscores.

```php
use App\Router;

$router = new Router();
$router->addRoute('/users/{userId}', function () {
    return 'User handler';
}, ['GET']);

$_SERVER['REQUEST_METHOD'] = 'GET';
$router->setPath('/users/42?include=profile');

$handler = $router->getResponse();
$params = $router->getParams();

echo $params['userId']; // "42"
$handler();
```

Query strings are ignored during path matching. Captured route parameters are available from `getParams()` after a successful `getResponse()` call. The request method is read from `$_SERVER['REQUEST_METHOD']`; route methods are normalized to uppercase.

An unknown path raises `RouteNotFoundException` (404). A known path registered for other HTTP methods raises `MethodNotAllowedException` (405).

The `App` facade also provides `get($uri, $handler)`, `post($uri, $handler)`, and `map($uri, $handler, $methods)` helpers for registering routes.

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

## Scope and security

This repository is an educational framework, not a production-ready application framework. The front controller expects a web-server configuration that forwards requests to `index.php`.

Keep real credentials and environment-specific configuration outside source control. The included example application should only be used with disposable local development settings; never place production secrets in tracked PHP files.
