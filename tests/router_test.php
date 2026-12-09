<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Router;
use App\Exceptions\MethodNotAllowedException;
use App\Exceptions\RouteNotFoundException;

function routeExpect($condition, $message)
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$router = new Router();
$router->addRoute('/users/{userId}', function () {}, 'get');
$_SERVER['REQUEST_METHOD'] = 'GET';
$router->setPath('/users/42?include=profile');
routeExpect(is_callable($router->getResponse()), 'Parameterized GET route should resolve.');
routeExpect($router->getParams() === ['userId' => '42'], 'Named route parameters should be exposed.');

$_SERVER['REQUEST_METHOD'] = 'POST';
try {
    $router->getResponse();
    throw new RuntimeException('A matching path with the wrong method should fail.');
} catch (MethodNotAllowedException $e) {
    // Expected.
}

$router->setPath('/missing');
try {
    $router->getResponse();
    throw new RuntimeException('An unknown path should fail.');
} catch (RouteNotFoundException $e) {
    // Expected.
}

echo "Router tests passed.\n";
