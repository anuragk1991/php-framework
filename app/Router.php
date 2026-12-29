<?php

namespace App;

use App\Exceptions\MethodNotAllowedException;
use App\Exceptions\RouteNotFoundException;

class Router
{
    protected $path = '/';
    protected $routes = [];
    protected $params = [];

    public function addRoute($uri, $handler, $methods = ['GET'])
    {
        $methods = is_array($methods) ? $methods : [$methods];
        $methods = array_values(array_unique(array_map('strtoupper', $methods)));
        $uri = '/' . trim($uri, '/');

        $segments = preg_split('/(\{[A-Za-z_][A-Za-z0-9_]*\})/', $uri, -1, PREG_SPLIT_DELIM_CAPTURE);
        $pattern = '';
        foreach ($segments as $segment) {
            if (preg_match('/^\{([A-Za-z_][A-Za-z0-9_]*)\}$/', $segment, $match)) {
                $pattern .= '(?P<' . $match[1] . '>[^/]+)';
            } else {
                $pattern .= preg_quote($segment, '#');
            }
        }

        $this->routes[] = [
            'pattern' => '#^' . $pattern . '$#D',
            'handler' => $handler,
            'methods' => $methods,
        ];
    }

    public function setPath($path = '/')
    {
        $path = parse_url($path, PHP_URL_PATH) ?: '/';
        $this->path = '/' . trim($path, '/');
        if ($this->path === '') {
            $this->path = '/';
        }
        $this->params = [];
    }

    public function getParams()
    {
        return $this->params;
    }

    public function getResponse()
    {
        $method = strtoupper(isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : 'GET');
        $pathMatched = false;
        $allowedMethods = [];

        foreach ($this->routes as $route) {
            if (!preg_match($route['pattern'], $this->path, $matches)) {
                continue;
            }

            $pathMatched = true;
            if (!in_array($method, $route['methods'], true)) {
                $allowedMethods = array_merge($allowedMethods, $route['methods']);
                continue;
            }

            $this->params = array_filter($matches, function ($key) {
                return is_string($key);
            }, ARRAY_FILTER_USE_KEY);

            return $route['handler'];
        }

        if ($pathMatched) {
            throw new MethodNotAllowedException($allowedMethods);
        }

        throw new RouteNotFoundException;
    }
}
