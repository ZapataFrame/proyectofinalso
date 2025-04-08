<?php
namespace App\Controllers\Pages;
use App\Controllers\Controller;
use App\Models\Logs;
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
class LogsController extends Controller
{

    private $logs;
    public function __construct()
    {
        $this->logs = new Logs();
    }
    public function index()
    {
        $allLogs = $this->logs->latest(20, 'id', 'DESC');

        return $this->view('logs', [
            'LogsData' => $allLogs
        ]);
    }
}
?>