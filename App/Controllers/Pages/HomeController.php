<?php
namespace App\Controllers\Pages;
class HomeController
{
    public function index()
    {
        return $this->view('Pages.index');
    }
    public function view($route)
    {
        $route = str_replace(".", "/", $route);
        if (file_exists(VIEWS_PATH . "/{$route}.php")) {
            ob_start();
            include VIEWS_PATH . "/{$route}.php";
            $content = ob_get_clean();
            return $content;
        } else {
            echo "El archivo " . VIEWS_PATH . "/{$route}.php" . " no existe";
        }
    }
}
?>