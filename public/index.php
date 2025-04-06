<?php

define('APP_ROOT', dirname(__DIR__,1));
define('CONTROLLERS_PATH', APP_ROOT . '/app/Controllers');
define('VIEWS_PATH', APP_ROOT . '/Resources/Views');

require_once '../autoload.php';
require_once '../Routes/web.php';

?>