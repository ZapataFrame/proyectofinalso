<?php
namespace Lib;
class Route
{
    private static $routes = [];

    public static function get($uri, $callback)
    {
        self::$routes['GET'][$uri] = $callback;
    }
    public static function post($uri, $callback)
    {
        self::$routes['POST'][$uri] = $callback;
    }
    public static function dispatch()
    {

        $uri = $_SERVER['REQUEST_URI'];
        $uri = trim($uri, '/');
        $uri = str_replace('proyectofinal/public', "", $uri);
        $uri = ($uri == '') ? '/' : $uri;
        $method = $_SERVER['REQUEST_METHOD'];

        foreach (self::$routes[$method] as $route => $callback) {
            // echo $route . " con " . $uri . "<br>";
            if ($route == $uri) {
                $callback();
                return;
            }
        }
        
        //implementar la pagina not found
        echo "404 not found";
    }
}


?>