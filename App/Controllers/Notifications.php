<?php
namespace App\Controllers;

use App\Models\SystemNotifications;
class Notifications extends Controller
{
    private $SystemNotifications;

    public function __construct()
    {
        $this->SystemNotifications = new SystemNotifications();
    }

    public function getNotifications()
    {
        $notifications = $this->SystemNotifications->getUnread();
        echo json_encode($notifications);
    }
    public function markAsRead()
    {
        header('Content-Type: application/json');
        $id_notification = $this->post("id");
        $result = $this->SystemNotifications->markAsRead($id_notification);
        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Se marco como leido','id'=>$id_notification]);
        } else {
            echo json_encode(['success' => false, 'message' => 'No se marco como leido','id'=>$id_notification]);
        }
    }
}
?>