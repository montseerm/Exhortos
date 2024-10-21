<?php

namespace App\Http\Controllers\Identity;

use App\Models\EstadoModel;

class Estado
{
    public function show($token)
    {
        return EstadoModel::where('token', $token)->first();
    }

    public function save($name, $token, $urls)
    {
        $estado = new EstadoModel();
        $estado->name = $name;
        $estado->token = $token;
        $estado->urls = $urls;
        $estado->save();
    }
}
