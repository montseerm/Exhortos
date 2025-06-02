<?php

namespace App\Livewire\Dashboard;

use Carbon\Carbon;
use Livewire\Component;
use Livewire\Attributes\Reactive;
use App\Http\Controllers\Exhorto\Estadistica;

class ExhortosPorEstadoChart extends Component
{
    #[Reactive]
    public $year;

    public $chartData = [];

    public function mount()
    {
        $this->chartData = $this->getChartData();
    }

    private function getChartData()
    {
        $date = Carbon::createFromFormat('Y', $this->year);
        $startOfYear = $date->startOfYear()->format('Y-m-d');
        $endOfYear = $date->endOfYear()->format('Y-m-d');

        $estadistica = new Estadistica($startOfYear, $endOfYear);

        $exhortosRecibidos = $estadistica->totalExhortosRecibidosPorEstado();
        $exhortosEnviados = $estadistica->totalExhortosEnviadosPorEstado();

        $labels = $exhortosRecibidos->pluck('name')->toArray();
        $dataRecibidos = $exhortosRecibidos->pluck('total')->toArray();
        $dataEnviados = $exhortosEnviados->pluck('total')->toArray();

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Recibidos',
                    'data' => $dataRecibidos,
                    'backgroundColor' => 'rgba(30, 146, 130, 1)',
                ],
                [
                    'label' => 'Enviados',
                    'data' => $dataEnviados,
                    'backgroundColor' => 'rgba(25, 88, 82, 1)',
                ],
            ],
        ];
    }

    public function render()
    {
        $this->chartData = $this->getChartData();

        $this->dispatch('ExhortosPorEstadoChart', charData: $this->chartData);

        return view('livewire.dashboard.exhortos-por-estado-chart');
    }
}
