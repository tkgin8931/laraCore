<?php

class Router {
    private $routes = [];

    public function add($path, $controller, $action) {
        $this->routes[$path] = ['container' => $controller, 'action' => $action];
    }

    public function resolve($uri) {
        $path = parse_url($uri, PHP_URL_PATH);
        if(isset($this->routes[$path])) {
            return $this->routes[$path];
        }
        return null;
    }

    public function getRoutes() {
        return $this->routes;
    }
}