<?php
namespace App\Controllers\Pages;
use App\Controllers\Controller;
use App\Models\User;
class UsuariosController extends Controller
{
    private $User;
    public function __construct()
    {
        $this->User = new User;
    }
    public function index()
    {
        // obtener usuarios para mostrar en los usuarios
        $UseriosData = $this->User->latest(20, 'id', 'DESC');

        return $this->view('usuarios', [
            'UseriosData' => $UseriosData
        ]);
    }
}
?>