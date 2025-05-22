<?php

namespace App\Http\Controllers\Exhorto;

use App\Models\EstadoModel;
use App\Models\RegistrarExhortoModel;

class Estadistica
{
    /**
     * Validación OPC: Se valida que los archivos enviados sean los mismos que los recibidos.
     * 
     * Validación aplicada a partir de la fecha 2025-05-07.
     */
    public function countExhortosValidation($exhortos): int
    {
        $exhortosBeforeValidation = $exhortos->whereDate('created_at', '<=', '2025-05-07')->count();
        $exhortosAfterValidation = $exhortos->whereDate('created_at', '>', '2025-05-07')->with('archivos')->get();

        $validCount = 0;

        foreach ($exhortosAfterValidation as $exhorto) {
            $totalArchivosRequest = count($exhorto->request['archivos'] ?? []);
            $totalArchivosRecibidos = $exhorto->archivos->count();

            if ($totalArchivosRequest === $totalArchivosRecibidos) {
                $validCount++;
            }
        }

        return $validCount + $exhortosBeforeValidation;
    }




    public function totalExhortosEnviados(): int
    {
        $exhortos = RegistrarExhortoModel::where('type', 'send')
            ->where('response.success', true)
            ->has('archivos');

        return $this->countExhortosValidation($exhortos);
    }


    public function totalExhortosRecibidos()
    {
        $exhortos = RegistrarExhortoModel::where('type', 'receive')
            ->where('response.success', true)
            ->has('archivos');

        return $this->countExhortosValidation($exhortos);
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
