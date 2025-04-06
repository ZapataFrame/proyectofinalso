<?php
namespace App\Controllers\Pages;
use App\Controllers\Controller;
class ManualesController extends Controller
{
    public function index()
    {
        return $this->view('manuales',[

        ]);
    }
}
?>