<?php
use App\Controllers\Notifications;
use App\Controllers\Pages\ErrorController;
use App\Controllers\Pages\ManualesController;
use App\Models\SystemMetrics;
use App\Models\SystemNotifications;
use App\Models\SystemServices;
use Lib\Route;
use App\Controllers\AuthController;
use App\Controllers\Pages\LogsController;
use App\Controllers\Pages\MonitoreoController;
use App\Controllers\Pages\ServiciosController;
use App\Controllers\Pages\SoporteController;
use App\Controllers\Pages\UsuariosController;
use App\Controllers\Pages\LoginController;
use App\Controllers\Pages\TerminalController;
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
        echo "Esta es la pagina de registro";
    }
);
Route::get(
    '/logout',
    [AuthController::class, 'logout']
);

Route::get(
    '/home',
    [HomeController::class, 'index']
);

Route::get(
    '/terminal',
    [TerminalController::class, 'index']
);
Route::get(
    '/usuarios',
    [UsuariosController::class, 'index']
);

Route::get(
    '/servicios',
    [ServiciosController::class, 'index']
);

Route::get(
    '/monitoreo',
    [MonitoreoController::class, 'index']
);

Route::get(
    '/view-logs',
    [LogsController::class, 'index']
);

Route::get(
    '/manuales',
    [ManualesController::class, 'index']
);
Route::get(
    '/soporte',
    [SoporteController::class, 'index']
);


// metodos get para fetch
Route::get(
    '/get-metrics',
    [SystemMetrics::class, 'getMetricsJson']
);
Route::get(
    '/get-services',
    [SystemServices::class, 'getServicesJson']
);
Route::get(
    '/get-notifications',
    [Notifications::class, 'getNotifications']
);

// metodos post
Route::post(
    '/exucute-command',
    function () {
        TerminalController::commandHandler();
    }
);
// alomejor deberia de ser mas especifico con estas rutas
Route::post(
    '/login',
    [AuthController::class, 'login']
);

Route::post(
    '/register',
    [AuthController::class, 'register']
);

Route::post(
    '/delete',
    [AuthController::class, 'delete']
);

Route::post(
    '/update-privileges',
    [AuthController::class, 'updateSudoPrivileges']
);
Route::post(
    '/view-logs/upload-to-repo',
    [LogsController::class, 'uploadToRepo']
);
Route::post(
    '/servicios/control',
    [ServiciosController::class, 'controlarServicio']
);

Route::post(
    '/notifications/markasread',
    [Notifications::class, 'markAsRead']
);

Route::setNotFound([ErrorController::class, 'notFound']);

Route::dispatch();
?>