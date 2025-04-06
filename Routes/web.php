<?php
use Lib\Route;
use App\Controllers\TerminalController;
use App\Controllers\Pages\HomeController;

Route::get(
    '/',
    [HomeController::class,'index']
);
Route::get(
    '/login',
    function () {
        echo "hola desde la pagina login";
    }
);
Route::get(
    '/register',
    function () {
        echo "hola desde la pagina register";
    }
);

Route::get(
    '/home',
    function () {
        echo "hola desde la pagina principal";
    }
);

Route::get(
    '/terminal',
    function () {
        echo "hola desde la pagina principal";
    }
);
Route::get(
    '/usuarios',
    function () {
        echo "hola desde la pagina principal";
    }
);

Route::get(
    '/servicios',
    function () {
        echo "hola desde la pagina principal";
    }
);

Route::get(
    '/monitoreo',
    function () {
        echo "hola desde la pagina principal";
    }
);

Route::get(
    '/logs',
    function () {
        echo "hola desde la pagina principal";
    }
);

Route::get(
    '/soporte',
    function () {
        echo "hola desde la pagina principal";
    }
);
Route::post(
    '/exucute-command',
    function () {
        TerminalController::commandHandler();
    }
);
Route::dispatch();
?>