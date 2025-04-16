<?php
namespace App\Models;

class User extends Model
{
    protected $table = 'usuarios';

    private $id;
    private $username;
    private $password;

    private $admin;

    public function __construct($username = '', $password = '', $admin = 0)
    {
        parent::__construct();
        $this->username = $username;
        $this->password = $password;
        $this->admin = $admin;
    }

    public function validate()
    {
        if (!$this->prepare("SELECT id, admin FROM {$this->table} WHERE usuario = ? AND contraseña = ?")) {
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
            $this->admin = $result['admin'];
            return true;
        }

        return false;
    }

    public function create()
    {
        if (!$this->prepare("INSERT INTO {$this->table} (usuario, contraseña, admin) VALUES (?, ?, ?)")) {
            return false;
        }

        $this->bindParams("ssi", $this->username, $this->password, $this->admin);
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
    public function updatePassword($newPassword)
    {
        if (!$this->prepare("UPDATE {$this->table} SET contraseña = ? WHERE id = ?")) {
            return false;
        }

        $this->bindParams("si", $newPassword, $this->id);
        $result = $this->execute();
        $this->closeStatement();

        return $result;
    }

    public function updatePrivileges($id, $admin)
    {
        if (!$this->prepare("UPDATE {$this->table} SET admin = ? WHERE id = ?")) {
            return false;
        }

        $this->bindParams("si", $admin, $id);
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

    public function getId()
    {
        return $this->id;
    }
    public function getUsername()
    {
        return $this->username;
    }

    public function getPrivileges()
    {
        return $this->admin;
    }
}