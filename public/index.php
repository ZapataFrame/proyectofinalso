<?php
use Config\Paths;
require_once '../autoload.php';
session_start();

// constantes que se aplican a todo el proyecto
define('APP_ROOT', dirname(__DIR__, 1));
define('VIEWS_PATH', APP_ROOT . '/Resources/Views');
define('BASE_PATH', Paths::BASE_PATH);

require_once '../Routes/web.php';
?>