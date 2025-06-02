<?php

namespace App\Livewire\Dashboard;

use Carbon\Carbon;
use Livewire\Component;
use Livewire\Attributes\Reactive;
use App\Http\Controllers\Exhorto\Estadistica;

class MateriasRecibidasTotalChart extends Component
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

        $totalMateriasRecibidas = $estadistica->totalMateriasRecibidas();

        $labels = array_keys($totalMateriasRecibidas);
        $data = array_values($totalMateriasRecibidas);

        $colores = [
            "#007f5f",
            "#2d6a4f",
            "#375853",
            "#569182",
            "#6a9dab",
            "#79b4b7",
            "#7fb685"
        ];

        return [
            'labels' => $labels,
            'datasets' => [[
                'label' => 'Materias recibidas',
                'data' => $data,
                'hoverOffset' => 4,
                'backgroundColor' => $colores,
            ]],
        ];
    }

    public function render()
    {
        $this->chartData = $this->getChartData();

        $this->dispatch('materiasRecibidasTotalChart', charData: $this->chartData);

        return view('livewire.dashboard.materias-recibidas-total-chart');
    }
}
