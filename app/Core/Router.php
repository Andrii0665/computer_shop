<?php

class Router
{
    private array $routes = [];


    public function get(string $path, array $handler): void
    {
        $this->routes['GET'][$path] = $handler;
    }


    public function post(string $path, array $handler): void
    {
        $this->routes['POST'][$path] = $handler;
    }


    public function dispatch(
        string $method,
        string $uri,
        string $base
    ): void {

        $path = parse_url($uri, PHP_URL_PATH);

        $path = substr($path, strlen(rtrim($base, '/')));

        $path = '/' . trim($path, '/');

        $handler = $this->routes[$method][$path] ?? null;


        if ($handler === null) {

            http_response_code(404);

            View::render(
                'pages/404',
                ['title' => '404'],
                'layout_plain'
            );

            return;
        }


        [$class, $action] = $handler;


        $controller = new $class();

        $controller->$action();
    }
}