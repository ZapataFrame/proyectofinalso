<?php
namespace App\Controllers\Pages;
use App\Controllers\Controller;
class ErrorController extends Controller
{
    public function notFound()
    {
        return $this->view('errors/404',[

        ]);
    }
}
?>