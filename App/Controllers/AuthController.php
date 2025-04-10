<?php
namespace App\Controllers;

use App\Models\SystemLogs;
use App\Models\User;
class AuthController extends Controller
{
    private $logs;
    public function __construct()
    {
        $this->logs = new SystemLogs();
    }
    public function login()
    {
        $username = $this->post('username');
        $password = $this->post('password');

        if (is_null($username) || is_null($password)) {
            $this->redirect('/login?status=empty');
            return;
        }

        $user = new User($username, md5($password));

        if ($user->validate()) {
            $this->startSession($user);
            $this->logs->logEvent('AUTH', 'LOG IN', "SUCCESS");
            $this->redirect('');
        } else {
            $this->logs->logEvent('AUTH', 'LOG IN', "FAILURE", [
                'username' => $username,
                'ip' => $_SERVER['REMOTE_ADDR']
            ]);
            $this->redirect('/login?status=fail');
        }
    }

    private function startSession(User $user)
    {
        $_SESSION['auth'] = true;
        $_SESSION['user'] = [
            'id' => $user->getId(),
            'username' => $user->getUsername(),
            'ip' => $_SERVER['REMOTE_ADDR'],
            'login_time' => date("Y-m-d H:i:s")
        ];
        ;
    }

    public function register()
    {
    }

    public function logout()
    {
        $this->logs->logEvent('AUTH', 'LOG OUT', "SUCCESS");
        session_destroy();
        $this->redirect('/login');
    }

}
?>