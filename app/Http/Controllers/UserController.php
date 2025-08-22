<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController
{
    public function index ()
    {
        return view ('user.index');
    }

    public function kontak ()
    {
        return view ('user.kontak');
    }
    public function list ()
    {
        return view ('user.list');
    }
}
