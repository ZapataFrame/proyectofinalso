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
            // manejar error 
        }

        $this->connection->set_charset("utf8mb4");
    }

    protected function prepare(string $sql)
    {
        $this->stmt = $this->connection->prepare($sql);
        if (!$this->stmt) {
            $this->lastError = $this->connection->error;
            return false;
        }
        return true;
    }

    protected function bindParams(string $types, ...$params)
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

    protected function fetchAll()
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

    /**
     * Summary of latest
     * @param mixed $limit n cantidad de elementos
     * @param mixed $orderColumn la columna la cual se va a ordenar la info
     * @param mixed $orderDirection el orden de la info 'DESC' 'ASC'
     * @return array los datos regresados de la consulta
     */
    public function latest($limit = 10, $orderColumn = 'id', $orderDirection = 'DESC')
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY {$orderColumn} {$orderDirection} LIMIT ?";
        if (!$this->prepare($sql)) {
            return [];
        }
        $this->bindParams("i", $limit);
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

    public function where(string $column, $value, $orderColumn = 'id', $orderDirection = 'DESC', $limit=50)
    {
        if (!$this->prepare("SELECT * FROM {$this->table} WHERE {$column} = ? ORDER BY {$orderColumn} {$orderDirection} LIMIT {$limit}")) {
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