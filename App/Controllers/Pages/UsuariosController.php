<?php
namespace App\Controllers\Pages;
use App\Controllers\Controller;
class UsuariosController extends Controller
{
    public function index()
    {
        return $this->view('usuarios',[

        ]);
    }
}
?>