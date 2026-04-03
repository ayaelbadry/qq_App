<?php

class Router
{
    private $routes = [];

    public function get($url, $action)
    {
        $this->routes['GET'][$url] = $action;
    }

    public function post($url, $action)
    {
        $this->routes['POST'][$url] = $action;
    }

    //define to router which method and controller will use according to the url like'/products' and method like 'GET' OR 'POST
   // in other words likning the url and method to the controller and method that will handle the request
  public function resolve()
{
    $httpMethod = $_SERVER['REQUEST_METHOD'];
    $url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

    $base = '/cool-air-native';
    $url = str_replace($base, '', $url);

    $url = ($url !== '/') ? rtrim($url, '/') : $url; 
    
    if ($url == '' || $url == null) {
        $url = '/';
    }

    if (isset($this->routes[$httpMethod][$url])) {

        $action = $this->routes[$httpMethod][$url];

        list($controllerPath, $method) = explode('@', $action);

        // controllerPath = front/FrontHomeController
        $parts = explode('/', $controllerPath);

        $folder = $parts[0]; // front
        $controllerName = $parts[1]; // FrontHomeController

        require_once __DIR__ . "/../controllers/$folder/$controllerName.php";

        $controller = new $controllerName();

        call_user_func([$controller, $method]);

    } else {
        echo "404 Not Found";
    }
  
}
}