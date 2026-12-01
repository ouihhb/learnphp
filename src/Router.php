<?php

namespace App;

class Router {
    private static $routes = [];

    public static function addRoute($path, $action, $method = 'GET') {
        self::$routes[]= [
            'method' => $method,
            'path' => $path,
            'action' => $action
        ];
    }

    public static function getRoutes() {
        return self::$routes;
    }

    public static function get(string $path, callable|array $action): void {
        self::addRoute($path, $action, 'GET');
    }

    public static function post(string $path, callable|array $action): void {
        self::addRoute($path, $action, 'POST');
    }

    public function __construct(private $path, private $method = 'GET') {
        $this->path = parse_url($this->path, PHP_URL_PATH);
    }

    public function match() {
        foreach (self::$routes as $route) {
            if ($route['path'] === $this->path && $route['method'] === $this->method) {
                return $route;
            }
        }
        return false;
    }

    public function allowedMethods(): array {
        return array_values(array_unique(array_column(array_filter(self::$routes,
            fn ($route) => $route['path'] === $this->path), 'method')));
    }
}
