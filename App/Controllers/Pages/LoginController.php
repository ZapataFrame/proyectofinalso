<?php
namespace App\Controllers\Pages;
use App\Controllers\Controller;
class LoginController extends Controller
{
    public function index()
    {
        return $this->view('login');
    }
}
?>