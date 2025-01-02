<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithPagination;
use Livewire\Attributes\Computed;

use App\Http\Controllers\ExhortosController;

class TablaExhortos extends Component
{
    use WithPagination;

    #[Computed]
    #[On('search')]
    public function exhortos($type = '', $from = '', $to = '', $date = '', $status = '')
    {
        $exhortosController = new ExhortosController($type, $from, $to, $date, $status);

        return $exhortosController->exhortos();
    }

    public function render()
    {
        return view('livewire.tabla-exhortos');
    }
}
