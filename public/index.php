<?php
// constantes que se aplican a todo el proyecto
define('APP_ROOT', dirname(__DIR__,1));
define('BASE_PATH','/proyectofinal');
define('VIEWS_PATH', APP_ROOT . '/Resources/Views');

session_start();

require_once '../autoload.php';
require_once '../Routes/web.php';

?>