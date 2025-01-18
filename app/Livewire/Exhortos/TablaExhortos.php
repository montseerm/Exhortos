<?php

namespace App\Livewire\Exhortos;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;
use Livewire\Attributes\Computed;
use App\Http\Controllers\ExhortosController;

class TablaExhortos extends Component
{
    use WithPagination;

    public $type = '';
    public $from = '';
    public $to = '';
    public $date = '';
    public $status = '';

    #[On('search')]
    public function search($type, $from, $to, $date, $status)
    {
        $this->type = $type;
        $this->from = $from;
        $this->to = $to;
        $this->date = $date;
        $this->status = $status;

        $this->resetPage();
    }

    #[Computed]
    public function exhortos()
    {
        $exhortosController = new ExhortosController(
            $this->type,
            $this->from,
            $this->to,
            $this->date,
            $this->status
        );

        return $exhortosController->exhortos();
    }

    public function render()
    {
        return view('livewire.exhortos.tabla-exhortos');
    }
}
