<?php
namespace App\Controllers\Pages;
use App\Controllers\Controller;
use App\Models\SystemServices;
use Exception;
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

    public function controlarServicio()
    {
        header('Content-Type: application/json');
        $service = $this->Post('service');
        $action = $this->Post('action');
        $result = false;
        $response = '';
        try {
            switch ($action) {
                case 'start':
                    $result = $this->SystemServices->startService($service);
                    break;
                case 'stop':
                    $result = $this->SystemServices->stopService($service);
                    break;
                case 'restart':
                    $result = $this->SystemServices->restartService($service);
                    break;
                default:
                    $response = ['success' => false, 'message' => 'Accion no valida'];
            }
            if ($result) {
                $response = ['success' => true, 'message' => 'Se realizo la accion'];
            } else {
                $response = ['success' => false, 'message' => 'Hubo un error al hacer la accion'];
            }

        }catch(Exception $e){
            $response = ['success' => false, 'message' => "Error en el servidor"];
        }
        echo json_encode($response);

    }

}
?>