<?php
namespace App\Controllers\Pages;
use App\Controllers\Controller;
class HomeController extends Controller
{
    public function index()
    {
        return $this->view('index',[
            'username'=>$_SESSION['user']['username'],
        ]);
    }
}
?>