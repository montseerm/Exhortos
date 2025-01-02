<?php

namespace App\Http\Controllers\Exhorto;

use App\Models\EstadoModel;
use App\Models\RegistrarExhortoModel;

class Estadistica
{
    public function totalExhortosEnviados()
    {
        return RegistrarExhortoModel::where('type', 'send')->has('archivos')->count();
    }

    public function totalExhortosRecibidos()
    {
        return RegistrarExhortoModel::where('type', 'receive')->has('archivos')->count();
    }

    public function totalExhortosRecibidosConRespuesta()
    {
        return RegistrarExhortoModel::where('type', 'receive')->has('archivos')->has('respuestas')->count();
    }

    public function totalExhortosRecibidosSinRespuesta()
    {
        return RegistrarExhortoModel::where('type', 'receive')->has('archivos')->doesntHave('respuestas')->count();
    }

    public function totalExhortosEnviadosConRespuesta()
    {
        return RegistrarExhortoModel::where('type', 'send')->has('archivos')->has('respuestas')->count();
    }

    public function totalExhortosEnviadosSinRespuesta()
    {
        return RegistrarExhortoModel::where('type', 'send')->has('archivos')->doesntHave('respuestas')->count();
    }

    public function totalExhortosRecibidosPorEstado()
    {
        return EstadoModel::all()->map(function ($estado) {
            return [
                'name' => $estado->name,
                'total' => $estado->exhortosRecibidos()
                    ->where('response.success', true)
                    ->has('archivos')
                    ->count(),
            ];
        });
    }

    public function totalExhortosEnviadosPorEstado()
    {
        return EstadoModel::all()->map(function ($estado) {
            return [
                'name' => $estado->name,
                'total' => $estado->exhortosEnviados()
                    ->where('response.success', true)
                    ->has('archivos')
                    ->count(),
            ];
        });
    }
}
