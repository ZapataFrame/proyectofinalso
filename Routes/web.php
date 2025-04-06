<?php
use App\Controllers\AuthController;
use Lib\Route;

use App\Controllers\Pages\LoginController;
use App\Controllers\TerminalController;
use App\Controllers\Pages\HomeController;

Route::get(
    '/',
    [HomeController::class, 'index']
);
Route::get(
    '/login',
    [LoginController::class, 'index']
);
Route::get(
    '/register',
    function () {
        echo "hola desde la pagina register";
    }
);
Route::get(
    '/logout',
    [AuthController::class,'logout']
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
Route::post(
    '/login',
    [AuthController::class,'login']
);
Route::dispatch();
?>