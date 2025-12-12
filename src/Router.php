<?php

class Router
{
    private $routes = [];

    public function get($path, $callBack)
    {
        $this->routes['GET'][$path] = $callBack;
    }
    public function post($path, $callBack)
    {
        $this->routes['POST'][$path] = $callBack;
    }
    public function put($path, $callBack)
    {
        $this->routes['PUT'][$path] = $callBack;
    }
    public function delete($path, $callBack)
    {
        $this->routes['DELETE'][$path] = $callBack;
    }
    
    public function dispatch($method, $path)
    {
        if (isset($this->routes[$method][$path])) {
            call_user_func($this->routes[$method][$path]);
        } else {
            http_response_code(404);
            echo "Not found 404";
        }
    }
}
