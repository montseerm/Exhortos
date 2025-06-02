<?php

namespace App\Livewire\Dashboard;

use Carbon\Carbon;
use Livewire\Component;
use Livewire\Attributes\Reactive;
use App\Http\Controllers\Exhorto\Estadistica;

class MateriasRecibidasChart extends Component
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

        $totalMateriasRecibidasPorMes = $estadistica->totalMateriasRecibidasPorMes();

        $labels = collect(array_keys($totalMateriasRecibidasPorMes))->values()->all();
        $claves = collect($totalMateriasRecibidasPorMes)->flatMap(fn($val) => array_keys($val))->unique()->values()->all();

        $colores = [
            "#007f5f",
            "#2d6a4f",
            "#375853",
            "#569182",
            "#6a9dab",
            "#79b4b7",
            "#7fb685"
        ];

        // Preparar datasets
        $datasets = [];
        foreach ($claves as $clave) {
            $data = [];
            foreach ($labels as $mes) {
                $data[] = $totalMateriasRecibidasPorMes[$mes][$clave] ?? 0;
            }
            $datasets[] = [
                'label' => $mapaMaterias[$clave] ?? $clave,
                'data' => $data,
                'pointStyle' => 'circle',
                'pointRadius' => 5,
                'pointHoverRadius' => 10,
                'backgroundColor' => $colores[array_search($clave, $claves) % count($colores)],

            ];
        }

        return [
            'labels' => $labels,
            'datasets' => $datasets
        ];
    }

    public function render()
    {
        $this->chartData = $this->getChartData();

        $this->dispatch('materiasRecibidasChart', charData: $this->chartData);

        return view('livewire.dashboard.materias-recibidas-chart');
    }
}
