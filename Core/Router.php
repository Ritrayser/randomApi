<?php

class Router {
    private $routes = [];
    
    public function addRoute($method, $path, $callback) {
        $this->routes[] = [$method, $path, $callback];
    }
    
    public function dispatch($method, $path) {
        foreach ($this->routes as $route) {
            if ($route[0] === $method && $route[1] === $path) {
                return $route[2];
            }
        }
        return null;
    }
}