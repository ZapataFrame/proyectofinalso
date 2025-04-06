<?php
namespace Lib;

use Config\Database;
use Exception;
use mysqli;
use RuntimeException;
// use App\Models\SystemLogs;

class DatabaseConnection
{
    private static $instance = null;

    /**
     * Metodo para obtener una conexion a la base de datos
     * @throws \RuntimeException //aqui si no se cumple manda un error
     * @return mysqli
     */
    public static function getInstance(): mysqli
    {
        try {
            if (self::$instance === null) {
                self::$instance = new mysqli(
                    Database::HOST,
                    Database::USERNAME,
                    Database::PASSWORD,
                    Database::NAME
                );

                if (self::$instance->connect_error) {
                    $error = new Exception(
                        "Error de conexión MySQL: " . self::$instance->connect_error,
                        self::$instance->connect_errno
                    );
                    throw $error;
                }

                self::$instance->set_charset("utf8");
            }
            return self::$instance;
        } catch (Exception $e) {
            // $logs = new SystemLogs;
            // queria hacer esto pero en mi clase hago una conexion... por lo que haria un bucle... la ultima vez que lo ejecute me genero 100mb de puro log 
            // $logs->logError("Database connection", $e);
        }
    }
    /**
     * Para serar la conexion a la base de datos;
     * @return void
     */
    public static function closeConnection(): void
    {
        if (self::$instance !== null) {
            self::$instance->close();
            self::$instance = null;
        }
    }
}