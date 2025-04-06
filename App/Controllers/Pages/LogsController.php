<?php
namespace App\Controllers\Pages;
use App\Controllers\Controller;
class LogsController extends Controller
{
    public function index()
    {
        return $this->view('logs',[

        ]);
    }
}
?>