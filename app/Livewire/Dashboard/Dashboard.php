<?php

namespace App\Livewire\Dashboard;

use Carbon\Carbon;
use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Http\Controllers\Exhorto\Estadistica;

class Dashboard extends Component
{
    public $years = [];
    public $selectedyear;

    public function mount()
    {
        $this->selectedyear = date('Y');
        $this->years = range(2025, date('Y'));
    }

    #[Computed]
    public function dashboard()
    {
        $date = Carbon::createFromFormat('Y', $this->selectedyear);
        $startOfYear = $date->startOfYear()->format('Y-m-d');
        $endOfYear = $date->endOfYear()->format('Y-m-d');

        $estadistica = new Estadistica($startOfYear, $endOfYear);

        $dashboard['exhortosEnviados'] = $estadistica->totalExhortosEnviados();
        $dashboard['exhortosRecibidos'] = $estadistica->totalExhortosRecibidos();

        return $dashboard;
    }

    public function render()
    {
        return view('livewire.dashboard.dashboard');
    }
}
