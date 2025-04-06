<?php
namespace App\Models;

use Config\DatabaseConfig;
use Exception;
use mysqli;

abstract class Model
{
    protected $connection;
    protected $table;
    protected $stmt;
    protected $lastError;

    public function __construct()
    {
        $this->connection();
    }

    protected function connection()
    {
        $this->connection = new mysqli(
            DatabaseConfig::HOST,
            DatabaseConfig::USERNAME,
            DatabaseConfig::PASSWORD,
            DatabaseConfig::NAME
        );

        if ($this->connection->connect_error) {
            throw new Exception(
                "Error de conexión MySQL: " . $this->connection->connect_error,
                $this->connection->connect_errno
            );
        }

        $this->connection->set_charset("utf8mb4");
    }

    protected function prepare(string $sql): bool
    {
        $this->stmt = $this->connection->prepare($sql);
        if (!$this->stmt) {
            $this->lastError = $this->connection->error;
            return false;
        }
        return true;
    }

    protected function bindParams(string $types, ...$params): bool
    {
        return $this->stmt->bind_param($types, ...$params);
    }

    protected function execute(): bool
    {
        if (!$this->stmt->execute()) {
            $this->lastError = $this->stmt->error;
            return false;
        }
        return true;
    }

    protected function getResult()
    {
        return $this->stmt->get_result();
    }

    protected function fetchAssoc()
    {
        return $this->getResult()->fetch_assoc();
    }

    protected function fetchAll(): array
    {
        return $this->getResult()->fetch_all(MYSQLI_ASSOC);
    }

    protected function closeStatement()
    {
        if ($this->stmt) {
            $this->stmt->close();
            $this->stmt = null;
        }
    }

    public function getLastError()
    {
        return $this->lastError;
    }

    // Métodos de consulta comunes
    public function all()
    {
        if (!$this->prepare("SELECT * FROM {$this->table}")) {
            return [];
        }

        if (!$this->execute()) {
            return [];
        }

        $result = $this->fetchAll();
        $this->closeStatement();
        return $result;
    }

    public function find($id)
    {
        if (!$this->prepare("SELECT * FROM {$this->table} WHERE id = ?")) {
            return null;
        }

        $this->bindParams("i", $id);

        if (!$this->execute()) {
            return null;
        }

        $result = $this->fetchAssoc();
        $this->closeStatement();
        return $result ?: null;
    }

    public function where(string $column, $value)
    {
        if (!$this->prepare("SELECT * FROM {$this->table} WHERE {$column} = ?")) {
            return [];
        }

        $type = $this->determineType($value);
        $this->bindParams($type, $value);

        if (!$this->execute()) {
            return [];
        }

        $result = $this->fetchAll();
        $this->closeStatement();
        return $result;
    }

    protected function determineType($value)
    {
        switch (gettype($value)) {
            case 'integer':
                return 'i';
            case 'double':
                return 'd';
            case 'string':
                return 's';
            default:
                return 'b'; // blob
        }
    }

    public function __destruct()
    {
        $this->closeStatement();
        if ($this->connection) {
            $this->connection->close();
        }
    }
}