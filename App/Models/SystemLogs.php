<?php
namespace App\Models;
use Config\LogsConfig;
use Exception;
use App\Models\SystemNotifications;

class SystemLogs extends Model
{
    private $LOGS_PATH = LogsConfig::ABSOLUTE_LOGS_PATH;
    private $RETENTION_DAYS = LogsConfig::RETENTION_DAYS;
    private $FORMAT = LogsConfig::FORMAT;

    private $SystemNotifications;
    private $LOGFILE;
    protected $table = 'logs';

    /**
     *  Definir la clase systemLogs
     * @param string $LOGS_PATH La ruta absoluta de la carpeta donde se guardaran los logs
     */
    public function __construct()
    {
        parent::__construct();
        $this->SystemNotifications = new SystemNotifications();
        // Crear directorio de logs si no existe
        if (!is_dir($this->LOGS_PATH)) {
            try {
                mkdir($this->LOGS_PATH, 0755, true);
            } catch (Exception $e) {
                error_log("Error al crear directorio log: " . $e->getMessage());
            }
        }
        $this->LOGFILE = date('Y-m-d') . '_system.log';
    }

    /**
     * Método para generar log de eventos del sistema
     * @param string $type Tipo de log (info, error, warning, debug)
     * @param string $action Accion que se realizo
     * @param string $message  Mensaje del log
     * @param array $contexto Información adicional de contexto
     * @return void
     */
    public function logEvent($type, $action, $message, $context = [])
    {
        // Generar nombre de archivo basado en fecha
        $this->LOGFILE = date('Y-m-d') . '_system.log';
        $fullpath = $this->LOGS_PATH . $this->LOGFILE;

        // si no esta iniciada iniciarla
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Preparar entrada de log
        $timestamp = date('Y-m-d H:i:s');
        $ipClient = $_SERVER['REMOTE_ADDR'] ?? 'CLI';
        $username = $_SESSION['user']['username'] ?? 'SYSTEM';
        $context = !empty($context) ? json_encode($context) : '';


        $type = strtoupper($type);
        $action = strtoupper($action);
        $message = strtoupper($message);

        // Formatear mensaje de log
        $line = sprintf(
            $this->FORMAT,
            $timestamp,
            $type,
            $action,
            $message,
            $username,
            $ipClient,
            $context
        );
        // Escribir log con control de errores
        try {
            file_put_contents($fullpath, $line, FILE_APPEND | LOCK_EX);
        } catch (Exception $e) {
            error_log("Error al escribir log: " . $e->getMessage());
        }

        // Escribir el log en la base de datos
        $this->saveLog($type, $action, $message, $username, $ipClient, $context);

        //hacer una notificacion si es importante
        // if ($type == "ERROR" || $type == "SERVICE" || $type == "INFO") {
            $this->SystemNotifications->create(6, "$type", "$action $message by $username");
        // }
    }

    /**
     * Método para rotar logs antiguos
     * @param int $retentionDays Días para mantener logs
     */
    public function rotate()
    {
        $archivosLog = glob($this->LOGS_PATH . '*.log');
        $limiteAntiguo = strtotime("-{$this->RETENTION_DAYS} days");

        foreach ($archivosLog as $archivo) {
            $fechaArchivo = filemtime($archivo);
            if ($fechaArchivo < $limiteAntiguo) {
                unlink($archivo);
                $this->logEvent(
                    'INFO',
                    "LOGFILE",
                    "ROTATE",
                    [
                        'NewPath' => basename($archivo)
                    ]
                );
            }
        }
    }

    /**
     * Método para registrar eventos críticos
     * @param string $action accion que se estaba realizando
     * @param Exception $excepcion Excepción capturada
     */
    public function logError($action, Exception $excepcion)
    {
        $this->logEvent(
            'ERROR',
            $action,
            'Excepción: ' . $excepcion->getMessage(),
            [
                'archivo' => $excepcion->getFile(),
                'linea' => $excepcion->getLine(),
                'traza' => $excepcion->getTraceAsString()
            ]
        );
    }


    /**
     * Funcion para guardar en base de datos el log
     * @param string $type Tipo de log (info, error, warning, debug)
     * @param string $action Accion que se realizo
     * @param string $message Mensaje del log
     * @param string $username usuario
     * @param string $ip direccion ip
     * @param string $context Información adicional de contexto
     * @return void
     */
    private function saveLog($type, $action, $message, $username, $ip, $context)
    {
        try {
            $sql = "INSERT INTO {$this->table} (type, action, message, username, ip, context) VALUES (?, ?, ?, ?, ?, ?)";
            $this->prepare($sql);
            $this->bindParams("ssssss", $type, $action, $message, $username, $ip, $context);
            $this->execute();
            $this->closeStatement();
        } catch (Exception $e) {
            error_log("Error al guardar en la base de datos " . $e->getMessage());
        }
    }
}
?>