<?php
namespace App\Controllers\Pages;
use App\Controllers\Controller;
use App\Models\Logs;
use Config\LogsConfig;
use Config\Paths;
use Exception;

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
        $type = $this->get('type') ?? NULL;
        $limit = $this->get('lastest') ?? '50';

        // SI hay filtro aplicarlo, si no no
        if ($type && $type != 'ALL') {
            $allLogs = $this->logs->where('type', $type, 'id', 'DESC', $limit);
        } else {
            $allLogs = $this->logs->latest($limit, 'id', 'DESC');
        }


        return $this->view('logs', [
            'LogsData' => $allLogs,
            'archivos' => $archivos,
            'LOGS_PATH' => LogsConfig::ABSOLUTE_LOGS_PATH
        ]);
    }
    public function getLogsFile()
    {
        // debe de haber funciones de php mas optima que ejecutar algo
        $archivos_text = shell_exec("ls " . LogsConfig::ABSOLUTE_LOGS_PATH);
        $archivos_text = trim($archivos_text);
        $archivos = explode("\n", $archivos_text);
        return $archivos;
    }
    public function uploadToRepo()
    {
        header('Content-Type: application/json');
        try {
            $command = Paths::SCRIPTS_PATH . "/push_logs.sh -u zapata -d " . logsConfig::ABSOLUTE_LOGS_PATH . " -o";
            $status = shell_exec($command);
            echo json_encode(['success' => true, 'message' => 'Se realizo el push', 'command' => $command, 'status' => $status]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Hubo un error al ejecutar']);
        }
    }
    public function startAutomaticUploadToRepo()
    {
        header('Content-Type: application/json');
        try {
            shell_exec(Paths::SCRIPTS_PATH . "/push_logs.sh -d " . logsConfig::ABSOLUTE_LOGS_PATH . " -i " . logsConfig::AUTO_PUSH_TIME);
            echo json_encode(['success' => true, 'message' => 'Ahora se realizara un push cada tiempo']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Hubo un error al ejecutar']);
        }
    }
}
?>