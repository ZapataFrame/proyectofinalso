<?php
namespace App\Models;

use Lib\DatabaseConnection;

class User
{
    private $id;
    private $username;
    private $password;

    public function __construct(string $username, string $password)
    {
        $this->username = $username;
        $this->password = $password;
    }

    public function validate(): bool
    {
        $db = DatabaseConnection::getInstance();
        $query = "SELECT id FROM usuarios WHERE usuario = ? AND contraseña = ?";
        $stmt = $db->prepare($query);
        $stmt->bind_param("ss", $this->username, $this->password);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $data = $result->fetch_assoc();
            $this->id = $data['id'];
            return true;
        }
        
        return false;
    }
    public function getId(): int
    {
        return $this->id;
    }
    public function getUsername(): string
    {
        return $this->username;
    }
}