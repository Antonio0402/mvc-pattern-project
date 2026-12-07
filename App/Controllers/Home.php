<?php

namespace App\Controllers;

use App\Framework\Controller;
use App\Framework\Response;

class Home extends Controller
{
    public function index(): Response
    {
        return $this->view('Home/home.php');
    }
}
