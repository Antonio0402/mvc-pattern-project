<?php

namespace App\Controllers\Admin;

use App\Framework\Controller;
use App\Framework\Response;

class Home extends Controller
{
    public function index(): Response
    {
        return $this->response->setBody('This is the Admin Home controller');
    }
}
