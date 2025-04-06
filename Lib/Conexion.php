<?php
namespace Lib;

use Config\Database;
use mysqli;
use RuntimeException;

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
        if (self::$instance === null) {
            self::$instance = new mysqli(
                Database::HOST,
                Database::USERNAME,
                Database::PASSWORD,
                Database::NAME
            );

            if (self::$instance->connect_error) {
                // aqui se podria implementar el log de un error
                throw new RuntimeException("Fallo en conexion a la base de datos: " . self::$instance->connect_error);
            }

            self::$instance->set_charset("utf8");
        }
        return self::$instance;

    }
    public static function closeConnection(): void
    {
        if (self::$instance !== null) {
            self::$instance->close();
            self::$instance = null;
        }
    }
}