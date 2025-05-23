<?php

namespace App\Http\Controllers\Exhorto;

use App\Models\EstadoModel;
use App\Models\RegistrarExhortoModel;

class Estadistica
{
    private $generalQueryExhortosRecibidos;
    private $generalQueryExhortosEnviados;

    public function __construct()
    {
        $this->generalQueryExhortosRecibidos = RegistrarExhortoModel::select('id', 'request.archivos', 'created_at')
            ->where('type', 'receive')
            ->where('response.success', true)
            ->has('archivos')
            ->with('archivos:id,registrar_exhorto_model_id');

        $this->generalQueryExhortosEnviados = RegistrarExhortoModel::select('id', 'request.archivos', 'created_at')
            ->where('type', 'send')
            ->where('response.success', true)
            ->has('archivos')
            ->with('archivos:id,registrar_exhorto_model_id');
    }

    /**
     * Validación: Se valida que los archivos enviados sean los mismos que los recibidos.
     * 
     * Validación aplicada a partir de la fecha 2025-05-07.
     */
    private function countExhortosValidation($exhortos): int
    {
        $exhortosBeforeValidation = (clone $exhortos)
            ->whereDate('created_at', '<=', '2025-05-07')
            ->count();

        $validCount = 0;

        (clone $exhortos)
            ->whereDate('created_at', '>', '2025-04-08')
            ->chunk(100, function ($chunk) use (&$validCount) {
                foreach ($chunk as $exhorto) {
                    $totalArchivosRequest = count($exhorto->request['archivos'] ?? []);
                    $totalArchivosRecibidos = $exhorto->archivos->count();

                    if ($totalArchivosRequest === $totalArchivosRecibidos) {
                        $validCount++;
                    }
                }
            });

        return $validCount + $exhortosBeforeValidation;
    }


    public function totalExhortosEnviados(): int
    {
        $exhortos = $this->generalQueryExhortosEnviados;

        return $this->countExhortosValidation($exhortos);
    }


    public function totalExhortosRecibidos()
    {
        $exhortos = (clone $this->generalQueryExhortosRecibidos);

        return $this->countExhortosValidation($exhortos);
    }

    public function totalExhortosRecibidosConRespuesta()
    {
        $exhortos = (clone $this->generalQueryExhortosRecibidos)
            ->has('respuestas');

        return $this->countExhortosValidation($exhortos);
    }

    public function totalExhortosRecibidosSinRespuesta()
    {
        $exhortos = (clone $this->generalQueryExhortosRecibidos)
            ->doesntHave('respuestas');

        return $this->countExhortosValidation($exhortos);
    }

    public function totalExhortosEnviadosConRespuesta()
    {
        $exhortos = (clone $this->generalQueryExhortosEnviados)
            ->has('respuestas');

        return $this->countExhortosValidation($exhortos);
    }

    public function totalExhortosEnviadosSinRespuesta()
    {
        $exhortos = (clone $this->generalQueryExhortosEnviados)
            ->doesntHave('respuestas');

        return $this->countExhortosValidation($exhortos);
    }

    public function totalExhortosRecibidosPorEstado()
    {
        return EstadoModel::all()->map(function ($estado) {
            $query = $estado->exhortosRecibidos()
                ->where('response.success', true)
                ->has('archivos');

            return [
                'name' => $estado->name,
                'total' => $this->countExhortosValidation($query),
            ];
        });
    }

    public function totalExhortosEnviadosPorEstado()
    {
        return EstadoModel::all()->map(function ($estado) {
            $query = $estado->exhortosEnviados()
                ->where('response.success', true)
                ->has('archivos');

            return [
                'name' => $estado->name,
                'total' => $this->countExhortosValidation($query),
            ];
        });
    }
}
