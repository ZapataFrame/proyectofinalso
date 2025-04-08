<?php
namespace App\Controllers\Pages;
use App\Controllers\Controller;
use App\Models\SystemMetrics;
class MonitoreoController extends Controller
{
    private $SystemMetrics;
    
    function __construct(){
        $this->SystemMetrics= new SystemMetrics;
    }
    public function index()
    {
        $metricas = $this->SystemMetrics->getMetrics();
        return $this->view('monitoreo', [
            'metricas'=>$metricas,
        ]);
    }

}
?>