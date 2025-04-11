<?php
namespace App\Models;

class User extends Model
{
    protected $table = 'usuarios';
    
    private $id;
    private $username;
    private $password;

    public function __construct(string $username = '', string $password = '')
    {
        parent::__construct();
        $this->username = $username;
        $this->password = $password;
    }

    public function validate()
    {
        if (!$this->prepare("SELECT id FROM {$this->table} WHERE usuario = ? AND contraseña = ?")) {
            return false;
        }
        
        $this->bindParams("ss", $this->username, $this->password);
        
        if (!$this->execute()) {
            return false;
        }
        
        $result = $this->fetchAssoc();
        $this->closeStatement();
        
        if ($result) {
            $this->id = $result['id'];
            return true;
        }
        
        return false;
    }

    public function create()
    {
        if (!$this->prepare("INSERT INTO {$this->table} (usuario, contraseña) VALUES (?, ?)")) {
            return false;
        }
        
        $this->bindParams("ss", $this->username, $this->password);
        $result = $this->execute();
        $this->closeStatement();
        
        return $result;
    }
    public function deleteById($id)
    {
        if (!$this->prepare("DELETE FROM {$this->table} where id = (?)")) {
            return false;
        }
        
        $this->bindParams("i", $id);
        $result = $this->execute();
        $this->closeStatement();
        
        return $result;
    }
    public function updatePassword(string $newPassword)
    {
        if (!$this->prepare("UPDATE {$this->table} SET contraseña = ? WHERE id = ?")) {
            return false;
        }
        
        $this->bindParams("si", $newPassword, $this->id);
        $result = $this->execute();
        $this->closeStatement();
        
        return $result;
    }

    public function findByUsername(string $username)
    {
        if (!$this->prepare("SELECT * FROM {$this->table} WHERE usuario = ?")) {
            return null;
        }
        
        $this->bindParams("s", $username);
        
        if (!$this->execute()) {
            return null;
        }
        
        $result = $this->fetchAssoc();
        $this->closeStatement();
        
        return $result ?: null;
    }

    public function getId(): int { return $this->id; }
    public function getUsername(): string { return $this->username; }
}