<?php

namespace App\Controllers;

class Web1 extends BaseController
{
    public function index(): string
    {
        return view('Web1_message');
    }
}
