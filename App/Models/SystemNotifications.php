<?php
namespace App\Models;

use Exception;
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

class SystemNotifications extends Model
{

    protected $table = "notifications";

    public function __construct()
    {
        parent::__construct();
    }
    public function create($user_id, $type, $message)
    {
        try {
            $sql = "INSERT INTO {$this->table} (user_id, type, message) VALUES (?, ?, ?)";
            $this->prepare($sql);
            $this->bindParams("iss", $user_id, $type, $message);
            $result = $this->execute();
            $this->closeStatement();
            return $result;
        } catch (Exception $e) {
            error_log("Error al guardar en la base de datos " . $e->getMessage());
        }
    }


    public function getUnread($user_id = 0)
    {
        // TENDRIA QUE IMPLEMENTAR LOGICA PARA QUE SE LE MANDEN A UN USUARIO EN ESPECIFICO;
        return $this->where("is_read", 0, "id", "DESC", 5);

    }


    public function markAsRead($notification_id)
    {
        $sql="UPDATE {$this->table} SET is_read = 1, read_at = NOW() WHERE id = ?";
        $this->prepare($sql);
        $this->bindParams("i", $notification_id);
        $result = $this->execute();
        $this->closeStatement();
        return $result;
    }


}
?>