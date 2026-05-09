<?php

namespace App\Core;

class Router {
    protected $routes = [];

    public function add($method, $uri, $controller) {
        // Convert {id} to a regex pattern or handle it simply
        $this->routes[] = [
            'method' => $method,
            'uri' => $uri,
            'controller' => $controller
        ];
    }

    public function dispatch($uri, $method) {
        $uri = parse_url($uri, PHP_URL_PATH);
        
        foreach ($this->routes as $route) {
            // Convert {id} to regex
            $pattern = preg_replace('/\{[a-zA-Z0-9]+\}/', '([a-zA-Z0-9]+)', $route['uri']);
            $pattern = str_replace('/', '\/', $pattern);
            $pattern = '/^' . $pattern . '$/';

            if ($route['method'] == $method && preg_match($pattern, $uri, $matches)) {
                array_shift($matches); // Remove full match
                return $this->callAction($route['controller'], $matches);
            }
        }

        http_response_code(404);
        echo "404 Not Found";
    }

    protected function callAction($controller, $params = []) {
        list($class, $method) = explode('@', $controller);
        $class = "App\Controllers\\" . $class;
        
        if (!class_exists($class)) {
            die("Controller $class not found");
        }

        $controllerInstance = new $class();
        if (!method_exists($controllerInstance, $method)) {
            die("Method $method not found in $class");
        }

        return call_user_func_array([$controllerInstance, $method], $params);
    }
}
