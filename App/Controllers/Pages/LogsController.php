<?php
namespace App\Controllers\Pages;
use App\Controllers\Controller;
use App\Models\Logs;
use App\Models\SystemLogs;
use Config\LogsConfig;
use Config\Paths;
use Exception;
class LogsController extends Controller
{

    private $logs;
    private $SystemLogs;
    public function __construct()
    {
        $this->logs = new Logs();
        $this->SystemLogs = new SystemLogs();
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
        try {
            // debe de haber funciones de php mas optima que ejecutar algo
            $archivos_text = shell_exec("ls " . LogsConfig::ABSOLUTE_LOGS_PATH);

            if ($archivos_text == NULL) {
                throw new Exception("Error al obtener logsfile:La carpeta de logs esta vacia, verifica si en la configuracion esta bien la ruta", 60);
            }

            $archivos_text = trim($archivos_text);
            $archivos = explode("\n", $archivos_text);
        } catch (Exception $e) {
            $this->SystemLogs->logError("getLogs", $e);
        }
        return $archivos;
    }
    public function uploadToRepo()
    {
        header('Content-Type: application/json');
        try {
            $command = 'sudo -u ' . LogsConfig::USER_GIT_PUSH . ' ' . Paths::SCRIPTS_PATH . "/push_logs.sh -d " . logsConfig::ABSOLUTE_LOGS_PATH . " -o";

            exec($command, $output, $code);

            $outputString = implode("\n", $output);

            // si la ejecucion dio error mandar un error
            if ($code !== 0) {
                echo json_encode(['success' => false, 'message' => 'Error al ejecutar']);
                throw new Exception("Error en script, Verifica que el usuario pueda ejecutar git, output:" . $outputString, $code);
            }

            //si el codigo es 0 significa que no hay ningun error 
            echo json_encode(['success' => true, 'message' => 'Se realizo el push']);
            $this->SystemLogs->logEvent('INFO', 'PUSH_LOGS', 'SUCCESS', ['output' => $outputString, 'code' => $code]);

        } catch (Exception $e) {
            $this->SystemLogs->logError("uploadLogs", $e);

            echo json_encode(['success' => false, 'message' => "Hubo un error al ejecutar"]);
        }
    }
}
?>