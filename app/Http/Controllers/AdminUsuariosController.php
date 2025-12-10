<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;

class AdminUsuariosController
{

    public function index()
    {
        //regrsa a la vista 
        return view('administracion.admin-usuarios');
    }
}
