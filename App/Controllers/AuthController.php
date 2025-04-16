<?php
namespace App\Controllers;

use App\Models\SystemLogs;
use App\Models\User;
use Exception;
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
            'login_time' => date("Y-m-d H:i:s"),
            'admin' => $user->getPrivileges()
        ];
        ;
    }

    public function register()
    {
        $username = urldecode($this->post('username'));
        $password = urldecode($this->post('password'));

        // creamos la instancia a la clase 
        $user = new User($username, md5($password));

        header('Content-Type: application/json');

        // si el username ya esta ocupado interrumpir el registro
        if ($user->findByUsername($username)) {
            $this->logs->logEvent('AUTH', 'REGISTER', "A_TAKEN", ['username' => $username]);
            echo json_encode(['success' => false, 'message' => 'El username ya esta tomado']);
            return;
        }

        // intenta crear el usuario
        if (!$user->create()) {
            $this->logs->logEvent('AUTH', 'REGISTER', "FAILURE", ['username' => $username]);
            echo json_encode(['success' => false, 'message' => 'No se pudo registrar el usuario']);
            return;
        }

        // crea el log 
        $this->logs->logEvent('AUTH', 'REGISTER', "SUCCESS", ['username' => $username]);
        echo json_encode(['success' => true, 'message' => 'Usuario registrado correctamente']);
    }
    public function delete()
    {
        try {
            $id = urldecode($this->post('id'));

            // creamos la instancia a la clase 
            $user = new User();
            header('Content-Type: application/json');
            // intenta eliminar el usuario
            if (!$user->deleteById($id)) {
                $this->logs->logEvent('AUTH', 'DELETE', "FAILURE", ['id' => $id]);
                echo json_encode(['success' => false, 'message' => 'No se pudo eliminar el usuario']);
                return;
            }

            // crea el log 
            $this->logs->logEvent('AUTH', 'DELETE', "SUCCESS", ['id' => $id]);
            echo json_encode(['success' => true, 'message' => 'Usuario eliminado correctamente']);
        } catch (Exception $e) {
            // Respuesta de error
            die(json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]));
        }
    }
    public function updateSudoPrivileges()
    {
        try {
            $id = urldecode($this->post('id'));
            $privileges = urldecode($this->post('privileges'));

            // creamos la instancia a la clase 
            $user = new User();
            header('Content-Type: application/json');

            // intenta actualizar el usuario
            if (!$user->updatePrivileges($id, $privileges)) {
                $this->logs->logEvent('AUTH', 'UPDATE', "FAILURE", ['id' => $id, 'privilegios' => $privileges]);
                echo json_encode(['success' => false, 'message' => 'No se pudo actualizar el usuario']);
                return;
            }

            // crea el log 
            $this->logs->logEvent('AUTH', 'UPDATE', "SUCCESS", ['id' => $id, 'privilegios' => $privileges]);
            echo json_encode(['success' => true, 'message' => 'Usuario actualizado correctamente']);
        } catch (Exception $e) {
            // Respuesta de error
            die(json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]));
        }
    }
    public function logout()
    {
        $this->logs->logEvent('AUTH', 'LOG OUT', "SUCCESS");
        session_destroy();
        $this->redirect('/login');
    }

}
?>