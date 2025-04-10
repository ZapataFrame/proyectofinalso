<?php
namespace App\Controllers\Pages;
use App\Controllers\Controller;
use App\Models\Logs;
use Config\LogsConfig;
use Config\Paths;

error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
class LogsController extends Controller
{

    private $logs;
    public function __construct()
    {
        $this->logs = new Logs();
    }
    public function index()
    {
        $archivos = $this->getLogsFile();
        $allLogs = $this->logs->latest(20, 'id', 'DESC');

        return $this->view('logs', [
            'LogsData' => $allLogs,
            'archivos' => $archivos,
            'LOGS_PATH' => LogsConfig::ABSOLUTE_LOGS_PATH
        ]);
    }
    public function getLogsFile()
    {
        // debe de haber funciones de php mas optima que ejecutar algo
        $archivos_text = shell_exec("ls /opt/lampp/htdocs/proyectofinal/logs/");
        $archivos_text = trim($archivos_text);
        $archivos = explode("\n", $archivos_text);
        return $archivos;
    }
    public function uploadToRepo()
    {
        shell_exec(Paths::SCRIPTS_PATH . "/push_logs.sh");
    }
}
?>