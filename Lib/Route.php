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

        $uri = str_replace(BASE_PATH, "", $uri);
        $uri = trim($uri, '/');
        $uri = "/$uri";

        // ignorar los ? futuros   agarra nadamas lo primero antes del ?
        $uri = explode('?', $uri)[0];

        $uri = ($uri == '') ? '/' : $uri;

        $method = $_SERVER['REQUEST_METHOD'];

        foreach (self::$routes[$method] as $route => $callback) {
            // echo $route . " con " . $uri . "<br>";


            if ($route == $uri) {
                // si no esta verificado... en la pagina web(puede interferir con otros proyectos alojados en el mismo el session)
                if ($route != '/login' && !isset($_SESSION['auth'])) {
                    header("location: " . BASE_PATH . "/login");
                    exit;
                }
                if (is_callable($callback)) {
                    $response = $callback();
                }
                ;

                if (is_array($callback)) {
                    $controller = new $callback[0];
                    $response = $controller->{$callback[1]}();
                }

                return;
            }
        }

        //implementar la pagina not found
        echo "404 not found";
        echo $uri;
    }
}


?>