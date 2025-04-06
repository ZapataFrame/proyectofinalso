<?php
namespace App\Controllers\Pages;
use App\Controllers\Controller;
class ServiciosController extends Controller
{
    public function index()
    {
        return $this->view('servicios',[

        ]);
    }
}
?>