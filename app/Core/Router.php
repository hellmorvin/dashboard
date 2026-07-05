<?php

namespace App\Core;

class Router
{
    private $routes = [];
    private $defaultController = 'Dashboard';
    private $defaultAction = 'index';

    public function setDefault($controller, $action = 'index')
    {
        $this->defaultController = $controller;
        $this->defaultAction = $action;
    }

    public function get($path, $route) { $this->addRoute('GET', $path, $route); }
    public function post($path, $route) { $this->addRoute('POST', $path, $route); }
    public function put($path, $route) { $this->addRoute('PUT', $path, $route); }
    public function delete($path, $route) { $this->addRoute('DELETE', $path, $route); }

    public function middleware($middleware)
    {
        $last = count($this->routes) - 1;
        if ($last >= 0) $this->routes[$last]['middleware'] = $middleware;
    }

    private function addRoute($method, $path, $route)
    {
        $this->routes[] = ['method' => $method, 'path' => $path, 'route' => $route];
    }

    public function dispatch($uri, $method)
    {
        $uri = '/' . trim($uri, '/');
        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) continue;
            $pattern = $this->convertToRegex($route['path']);
            if (preg_match($pattern, $uri, $params)) {
                array_shift($params);
                $this->matchRoute($route['route'], $params, $route['method']);
                return;
            }
        }
        http_response_code(404);
        echo '<h1>404</h1>';
    }

    private function matchRoute($route, $params, $method)
    {
        $parts = explode('@', $route);
        $controller = isset($parts[0]) ? $parts[0] : $this->defaultController;
        $action = isset($parts[1]) && $parts[1] !== '' ? $parts[1] : $this->defaultAction;

        $controllerClass = "App\\Controllers\\" . rtrim($controller, '/') . 'Controller';
        if (!class_exists($controllerClass)) {
            http_response_code(500);
            echo '<h1>500 — Controller not found</h1>';
            return;
        }

        $obj = new $controllerClass();
        $method = lcfirst($action);
        if (!method_exists($obj, $method)) {
            http_response_code(500);
            echo '<h1>500 — Method not found</h1>';
            return;
        }

        call_user_func_array([$obj, $method], $params);
    }

    private function convertToRegex($path)
    {
        $path = preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $path);
        return '#^' . $path . '$#';
    }
}
