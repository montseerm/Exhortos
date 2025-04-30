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
    public $dateDesde = '';
    public $dateHasta = '';
    public $status = '';
    public $exhortoOrigenId = '';
    public $juzgadoOrigenNombre = '';
    public $numeroExpedienteOrigen = '';

    #[On('search')]
    public function search($type, $from, $to, $dateDesde, $dateHasta, $status, $exhortoOrigenId, $juzgadoOrigenNombre, $numeroExpedienteOrigen)
    {
        $this->type = $type;
        $this->from = $from;
        $this->to = $to;
        $this->dateDesde = $dateDesde;
        $this->dateHasta = $dateHasta;
        $this->status = $status;
        $this->exhortoOrigenId = $exhortoOrigenId;
        $this->juzgadoOrigenNombre = $juzgadoOrigenNombre;
        $this->numeroExpedienteOrigen = $numeroExpedienteOrigen;

        $this->resetPage();
    }

    #[Computed]
    public function exhortos()
    {
        $exhortosController = new ExhortosController(
            $this->type,
            $this->from,
            $this->to,
            $this->dateDesde,
            $this->dateHasta,
            $this->status,
            $this->exhortoOrigenId,
            $this->juzgadoOrigenNombre,
            $this->numeroExpedienteOrigen
        );

        return $exhortosController->exhortos();
    }

    public function render()
    {
        return view('livewire.exhortos.tabla-exhortos');
    }
}
