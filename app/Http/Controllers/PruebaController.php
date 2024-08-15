<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PruebaController extends Controller
{
    public static function Prueba()
    {
        $materias = DB::connection('oracle')->select('select * from OPC.JUZGADOS_OPC_VIEW');
        return $materias;
    }
}
