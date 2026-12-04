<?php

class Router
{
    private $routes = [];

    private function addRoute($method, $uri, $handler, $middleware=null)
    {
        $this->routes[] = [
            'method' => $method,
            'uri' => $uri,
            'handler' => $handler,
            'middleware' => $middleware
        ];
    }

    public function get($uri, $handler)
    {
        $this->addRoute('GET', $uri, $handler);
    }

    public function post($uri, $handler, $middleware=null)
    {
        $this->addRoute('POST', $uri, $handler, $middleware);
    }

    public function dispatch()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = $_SERVER['REQUEST_URI'];

        $path = parse_url($uri, PHP_URL_PATH);

        $matched = false;
        $alloweMethods = [];

        foreach($this->routes as $route) {
            if($route['uri'] !== $path) {
                continue;
            }

            $allowedMethods[] = $method;

            if($route['method'] === $method) {
                $args = [];

                if($route['middleware']) {
                    try {
                        $args[] = $route['middleware']->validate();
                    } catch (InvalidArgumentException $e) {
                        http_response_code(422);
                        header('Content-Type: application/json');

                        echo json_encode(['error' => $e->getMessage()]);
                        return;
                    }
                }

                call_user_func($route['handler'], ...$args);
                return;
            }
        }
        
        if(!empty($allowedMethods)) {
            // HTTP says a 405 must include an Allow Header
            header('Allow: ' . implode((', ', $allowedMethods)));
            http_response_code(405);
            return;
        }

        http_response_code(404);
    }
}
