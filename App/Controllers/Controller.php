<?php
namespace App\Controllers;
use Exception;
class Controller
{
    public function view($route, $data = [])
    {
        // extrae el arreglo para que se pueda acceder en todos lados solo con la lave
        extract($data);

        $viewPath = VIEWS_PATH . "/Pages/{$route}.php";
        if (!file_exists($viewPath)) {
            echo ("Vista no encontrada: $viewPath");
        }
        // No uedo hacer el ob_starts porque quiensabe porque ya hay uno activo en toda la pagina
        // ob_start();
        include $viewPath;
        // $content = ob_get_clean();
        // return $content; 
    }
    public function post($param)
    {
        if (!isset($_POST[$param])) {
            return NULL;
        }
        return $_POST[$param];
    }
    public function get($param)
    {
        if (!isset($_GET[$param])) {
            return NULL;
        }
        return $_GET[$param];
    }

    public function redirect($url)
    {
        header('location: /proyectofinal/public/'.$url);

    }
}
?>