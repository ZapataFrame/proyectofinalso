<?php
// session_start();
define('APP_ROOT', dirname(__DIR__,1));
define('BASE_PATH','/proyectofinal/public');
define('CONTROLLERS_PATH', APP_ROOT . '/app/Controllers');
define('VIEWS_PATH', APP_ROOT . '/Resources/Views');
session_start();
require_once '../autoload.php';
require_once '../Routes/web.php';

?>