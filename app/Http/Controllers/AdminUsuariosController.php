<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminUsuariosController
{
    //regrsa a la vista 

    public function index()
    {
        return view('administracion.admin-usuarios');
    }

}
