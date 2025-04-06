<?php
namespace App\Models;
use Config\Logs;
use Lib\DatabaseConnection;
use Exception;
class SystemLogs
{
    private $LOGS_PATH = Logs::ABSOLUTE_LOGS_PATH;
    private $RETENTION_DAYS = Logs::RETENTION_DAYS;
    private $FORMAT = Logs::FORMAT;
    private $LOGFILE;

    /**
     *  Definir la clase systemLogs
     * @param string $LOGS_PATH La ruta absoluta de la carpeta donde se guardaran los logs
     */
    public function __construct()
    {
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
    public function logEvent($type, $action, $message, $context)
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
        $username = $_SESSION['username'] ?? 'SYSTEM';
        $context = !empty($context) ? json_encode($context) : '';

        // Formatear mensaje de log
        $line = sprintf(
            $this->FORMAT,
            $timestamp,
            strtoupper($type),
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
        $this->saveInDatabase($type, $action, $message, $username, $ipClient, $context);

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
    private function saveInDatabase($type, $action, $message, $username, $ip, $context)
    {
        // guardar el log en la base de datoss
        try {
            $conexion = DatabaseConnection::getInstance();
            $stmt = $conexion->prepare("INSERT INTO logs (type, action, message, username, ip, context) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $type, $action, $message, $username, $ip, $context);
            $stmt->execute();
        } catch (Exception $e) {
            error_log("Error al guardar log en base de datos: " . $e->getMessage());
        }
        DatabaseConnection::closeConnection();
    }
}
?>