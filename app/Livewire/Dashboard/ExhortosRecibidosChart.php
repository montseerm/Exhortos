<?php

namespace App\Livewire\Dashboard;

use Carbon\Carbon;
use Livewire\Component;
use Livewire\Attributes\Reactive;
use App\Http\Controllers\Exhorto\Estadistica;

class ExhortosRecibidosChart extends Component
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

        return [
            'labels' => ['Recibidos con respuesta', 'Recibidos sin respuesta'],
            'datasets' => [
                [
                    'label' => 'Exhortos Recibidos',
                    'data' => [
                        $estadistica->totalExhortosRecibidosConRespuesta(),
                        $estadistica->totalExhortosRecibidosSinRespuesta(),
                    ],
                    'backgroundColor' => ['rgba(75, 192, 192, 0.5)', 'rgba(54, 162, 235, 0.5)'],
                    'hoverOffset' => 4,
                ],
            ],
        ];
    }

    public function render()
    {
        $this->chartData = $this->getChartData();

        $this->dispatch('exhortosRecibidosChart', charData: $this->chartData);

        return view('livewire.dashboard.exhortos-recibidos-chart');
    }
}
