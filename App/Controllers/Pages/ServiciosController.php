<?php
namespace App\Controllers\Pages;
use App\Controllers\Controller;
use App\Models\SystemServices;
class ServiciosController extends Controller
{
    private $SystemServices;
    public function __construct()
    {
        $this->SystemServices = new SystemServices;
    }
    public function index()
    {
        $servicios = $this->SystemServices->getServices();
        return $this->view('servicios', [
            'servicios' => $servicios
        ]);
    }

}
?>