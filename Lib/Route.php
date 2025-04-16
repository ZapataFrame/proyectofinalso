<?php
namespace Lib;
class Route
{
    private static $routes = [];
    private static $notFoundCallback;

    public static function get($uri, $callback)
    {
        self::$routes['GET'][$uri] = $callback;
    }
    public static function post($uri, $callback)
    {
        self::$routes['POST'][$uri] = $callback;
    }
    public static function setNotFound($callback)
    {
        self::$notFoundCallback = $callback;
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

            if ($route == $uri) {
                // si no esta verificado... en la pagina web(puede interferir con otros proyectos alojados en el mismo el session)
                if ($route != '/login' && !isset($_SESSION['auth'])) {
                    header("location: " . BASE_PATH . "/login");
                    exit;
                }

                // podria hacerlo parte de la configuracion...
                $adminRoutes = [
                    '/usuarios',
                    '/servicios',
                    '/view-logs',
                    '/register',
                    '/delete',
                    '/update-privileges',
                    '/view-logs/upload-to-repo',
                    '/servicios/control',
                    '/get-services',
                ];

                if (in_array($uri, $adminRoutes) && $_SESSION['user']['admin'] != 1) {
                    header("Location: " . BASE_PATH . "/home");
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

        // Manejo del error 404
        if (self::$notFoundCallback) {
            if (is_callable(self::$notFoundCallback)) {
                call_user_func(self::$notFoundCallback);
            } elseif (is_array(self::$notFoundCallback)) {
                $controller = new self::$notFoundCallback[0];
                $controller->{self::$notFoundCallback[1]}();
            }
        } else {
            // Respuesta por defecto si no hay manejador 404 configurado
            header("HTTP/1.0 404 Not Found");
            echo "404 Not Found";
        }
    }
}


?>