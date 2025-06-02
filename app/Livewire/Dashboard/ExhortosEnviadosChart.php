<?php

namespace App\Livewire\Dashboard;

use Carbon\Carbon;
use Livewire\Component;
use Livewire\Attributes\Reactive;
use App\Http\Controllers\Exhorto\Estadistica;

class ExhortosEnviadosChart extends Component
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
            'labels' => ['Enviados con respuesta', 'Enviados sin respuesta'],
            'datasets' => [
                [
                    'label' => 'Exhortos Enviados',
                    'data' => [
                        $estadistica->totalExhortosEnviadosConRespuesta(),
                        $estadistica->totalExhortosEnviadosSinRespuesta(),
                    ],
                    // 'backgroundColor' => ['rgba(255, 99, 132, 0.5)', 'rgba(255, 159, 64, 0.5)'],
                    'backgroundColor' => ['#195852', '#1E9282'],
                    'hoverOffset' => 4,
                ],
            ],
        ];
    }

    public function render()
    {
        $this->chartData = $this->getChartData();

        $this->dispatch('ExhortosEnviadosChart', charData: $this->chartData);

        return view('livewire.dashboard.exhortos-enviados-chart');
    }
}
