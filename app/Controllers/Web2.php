<?php

namespace App\Controllers;

class Web2 extends BaseController
{
    public function index(): string
    {
        return view('Web2_message');
    }
}
