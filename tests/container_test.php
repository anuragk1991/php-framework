<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Container;

function expect($condition, $message)
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$container = new Container(['debug' => false, 'name' => 'demo']);
expect($container['debug'] === false, 'Scalar false values must be preserved.');
expect($container->name === 'demo', 'Property access must resolve registered values.');
expect($container['missing'] === null, 'Missing entries should return null.');
expect($container->has('missing') === false, 'has() should report missing entries.');

$calls = 0;
$container['service'] = function ($c) use (&$calls) {
    $calls++;
    return (object) ['debug' => $c['debug']];
};

expect($container->has('service') === true, 'has() should not require resolving a factory.');
expect($calls === 0, 'has() must not execute factories.');
$first = $container['service'];
$second = $container->service;
expect($first === $second, 'Factory results should be cached.');
expect($calls === 1, 'A factory should run once while cached.');

$container['service'] = function () {
    return 'replacement';
};
expect($container['service'] === 'replacement', 'Replacing an entry must invalidate its cached value.');

unset($container['service']);
expect($container->has('service') === false, 'Unsetting must remove the registration.');
expect($container['service'] === null, 'Unsetting must also remove the cached value.');

echo "Container tests passed.\n";
