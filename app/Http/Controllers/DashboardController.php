<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Exhorto\Estadistica as ExhortoEstadistica;

class DashboardController
{
    protected $estadistica;

    public function __construct(ExhortoEstadistica $estadistica)
    {
        $this->estadistica = $estadistica;
    }

    public function index()
    {
        $this->estadistica->setInicio('2024-01-01');
        $this->estadistica->setFin('2025-05-30');

        $exhortosEnviados = $this->exhortosEnviados();
        $exhortosRecibidos = $this->exhortosRecibidos();
        $exhortosRecibidosChart = $this->exhortosRecibidosChart();
        $exhortosEnviadosChart = $this->exhortosEnviadosChart();
        $exhortosEnviadosPorEstadoChart = $this->exhortosEnviadosPorEstadoChart();
        $exhortosRecibidosPorEstadoChart = $this->exhortosRecibidosPorEstadoChart();

        return view('dashboard', compact(
            'exhortosEnviados',
            'exhortosEnviadosChart',
            'exhortosRecibidos',
            'exhortosRecibidosChart',
            'exhortosEnviadosPorEstadoChart',
            'exhortosRecibidosPorEstadoChart'
        ));
    }

    public function exhortosEnviados()
    {
        return $this->estadistica->totalExhortosEnviados();
    }

    public function exhortosEnviadosChart()
    {
        return [
            'labels' => ['Enviados con respuesta', 'Enviados sin respuesta'],
            'values' => [
                $this->estadistica->totalExhortosEnviadosConRespuesta(),
                $this->estadistica->totalExhortosEnviadosSinRespuesta(),
            ],
        ];
    }

    public function exhortosEnviadosPorEstadoChart()
    {
        $estados = $this->estadistica->totalExhortosEnviadosPorEstado();
        $labels = $estados->pluck('name');
        $values = $estados->pluck('total');

        return [
            'labels' => $labels,
            'values' => $values,
        ];
    }

    public function exhortosRecibidosPorEstadoChart()
    {
        $estados = $this->estadistica->totalExhortosRecibidosPorEstado();
        $labels = $estados->pluck('name');
        $values = $estados->pluck('total');

        return [
            'labels' => $labels,
            'values' => $values,
        ];
    }

    public function exhortosRecibidos()
    {
        return $this->estadistica->totalExhortosRecibidos();
    }

    public function exhortosRecibidosChart()
    {
        return [
            'labels' => ['Recibidos con respuesta', 'Recibidos sin respuesta'],
            'values' => [
                $this->estadistica->totalExhortosRecibidosConRespuesta(),
                $this->estadistica->totalExhortosRecibidosSinRespuesta(),
            ],
        ];
    }
}
