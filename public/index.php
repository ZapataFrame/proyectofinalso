<?php
// constantes que se aplican a todo el proyecto
define('APP_ROOT', dirname(__DIR__,1));
define('BASE_PATH','/proyectofinal');
define('VIEWS_PATH', APP_ROOT . '/Resources/Views');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

require_once '../autoload.php';
require_once '../Routes/web.php';

?>