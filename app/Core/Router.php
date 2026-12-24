<?php

namespace App\Core;

/**
 * Router simples baseado em expressões regulares.
 * Suporta parâmetros dinâmicos no formato {id}.
 */
class Router
{
    private array $routes = [];

    public function get(string $path, $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    private function add(string $method, string $path, $handler): void
    {
        $this->routes[] = [
            'method'  => $method,
            'path'    => $path,
            'handler' => $handler,
        ];
    }

    public function dispatch(string $uri, string $method): void
    {
        // remove querystring e barra final
        $uri = parse_url($uri, PHP_URL_PATH);
        $uri = '/' . trim($uri, '/');

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            $pattern = preg_replace('#\{[a-zA-Z_]+\}#', '([^/]+)', $route['path']);
            $pattern = '#^' . rtrim($pattern, '/') . '/?$#';

            if ($pattern === '#^/?$#') {
                $pattern = '#^/$#';
            }

            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches);
                $this->call($route['handler'], $matches);
                return;
            }
        }

        http_response_code(404);
        $controller = new Controller();
        $controller->renderNotFound();
    }

    private function call($handler, array $params): void
    {
        [$controllerName, $action] = explode('@', $handler);
        $class = 'App\\Controllers\\' . $controllerName;

        if (!class_exists($class)) {
            http_response_code(500);
            die("Controller {$class} não encontrado.");
        }

        $controller = new $class();

        if (!method_exists($controller, $action)) {
            http_response_code(500);
            die("Método {$action} não encontrado em {$class}.");
        }

        call_user_func_array([$controller, $action], $params);
    }
}
