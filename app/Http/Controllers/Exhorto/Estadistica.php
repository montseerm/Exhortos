<?php

namespace App\Http\Controllers\Exhorto;

use App\Models\EstadoModel;
use App\Models\RegistrarExhortoModel;

class Estadistica
{
    public $inicio;
    public $fin;
    private $generalQueryExhortosRecibidos;
    private $generalQueryExhortosEnviados;

    public function __construct(string|null $inicio = null, string|null $fin = null)
    {
        $this->inicio = $inicio;
        $this->fin = $fin;

        $this->initializeQueries();
    }

    private function initializeQueries()
    {
        $this->generalQueryExhortosRecibidos = RegistrarExhortoModel::where('type', 'receive')
            ->where('response.success', true)
            ->where('complete', true);

        $this->generalQueryExhortosEnviados = RegistrarExhortoModel::where('type', 'send')
            ->where('response.success', true)
            ->where('complete', true);

        if ($this->inicio) {
            $this->generalQueryExhortosRecibidos->whereDate('created_at', '>=', $this->inicio);
            $this->generalQueryExhortosEnviados->whereDate('created_at', '>=', $this->inicio);
        }

        if ($this->fin) {
            $this->generalQueryExhortosRecibidos->whereDate('created_at', '<=', $this->fin);
            $this->generalQueryExhortosEnviados->whereDate('created_at', '<=', $this->fin);
        }
    }

    public function setInicio(string|null $inicio): void
    {
        $this->inicio = $inicio;
        $this->initializeQueries();
    }

    public function setFin(string|null $fin): void
    {
        $this->fin = $fin;
        $this->initializeQueries();
    }

    public function totalExhortosEnviados(): int
    {
        $this->initializeQueries();
        $exhortos = $this->generalQueryExhortosEnviados->count();

        return $exhortos;
    }

    public function totalExhortosRecibidos(): int
    {
        $this->initializeQueries();
        $exhortos = $this->generalQueryExhortosRecibidos->count();

        return $exhortos;
    }

    public function totalExhortosRecibidosConRespuesta(): int
    {
        $this->initializeQueries();
        $exhortos = $this->generalQueryExhortosRecibidos->has('respuestas')->count();

        return $exhortos;
    }

    public function totalExhortosRecibidosSinRespuesta(): int
    {
        $this->initializeQueries();
        $exhortos = $this->generalQueryExhortosRecibidos->doesntHave('respuestas')->count();

        return $exhortos;
    }

    public function totalExhortosEnviadosConRespuesta(): int
    {
        $this->initializeQueries();
        $exhortos = $this->generalQueryExhortosEnviados->has('respuestas')->count();

        return $exhortos;
    }

    public function totalExhortosEnviadosSinRespuesta(): int
    {
        $this->initializeQueries();
        $exhortos = $this->generalQueryExhortosEnviados->doesntHave('respuestas')->count();

        return $exhortos;
    }

    public function totalExhortosRecibidosPorEstado()
    {
        return EstadoModel::select('name')->get()->map(function ($estado) {
            $exhortos = $estado->exhortosRecibidos()
                ->where('response.success', true)
                ->where('complete', true)
                ->whereDate('created_at', '>=', $this->inicio)
                ->whereDate('created_at', '<=', $this->fin)
                ->count();

            return [
                'name' => $estado->name,
                'total' => $exhortos,
            ];
        });
    }

    public function totalExhortosEnviadosPorEstado()
    {
        return EstadoModel::select('name')->get()->map(function ($estado) {
            $exhortos = $estado->exhortosEnviados()
                ->where('response.success', true)
                ->where('complete', true)
                ->whereDate('created_at', '>=', $this->inicio)
                ->whereDate('created_at', '<=', $this->fin)
                ->count();

            return [
                'name' => $estado->name,
                'total' => $exhortos,
            ];
        });
    }
}
