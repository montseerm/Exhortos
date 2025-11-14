<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;

class AdminUsuariosController
{

    public function index()
    {
        // $users = User::with('roles')->get();
        // $roles = Role::all();

        //regrsa a la vista 
        return view('administracion.admin-usuarios');
    }

   
}
