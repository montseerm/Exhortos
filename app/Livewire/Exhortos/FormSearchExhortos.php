<?php

namespace App\Livewire\Exhortos;

use Livewire\Component;

use App\Http\Controllers\ExhortosController;

class FormSearchExhortos extends Component
{
    public $servicios;
    public $estados;
    public $type;
    public $identityFrom;
    public $catalogFrom;
    public $from;
    public $identityTo;
    public $catalogTo;
    public $to;
    public $dateDesde;
    public $dateHasta;
    public $status;
    public $exhortoOrigenId;
    public $juzgadoOrigenNombre;
    public $numeroExpedienteOrigen;

    public function mount()
    {
        $this->type = '';
        $this->identityFrom = '';
        $this->from = '';
        $this->identityTo = '';
        $this->to = '';
        $this->dateDesde = '';
        $this->dateHasta = '';
        $this->status = '';
        $this->exhortoOrigenId = '';
        $this->juzgadoOrigenNombre = '';
        $this->numeroExpedienteOrigen = '';

        $this->catalogFrom = [];
        $this->catalogTo = [];
        $this->estados = $this->estados();
        $this->servicios = $this->servicios();
    }

    public function updatedIdentityFrom()
    {
        $this->updateCatalogs('from', $this->identityFrom);
    }

    public function updatedIdentityTo()
    {
        $this->updateCatalogs('to', $this->identityTo);
    }

    private function updateCatalogs($direction, $identity)
    {
        if ($identity === 'Estado') {
            $this->setCatalogs($direction, 'Servicio', $this->estados, $this->servicios);
        } elseif ($identity === 'Servicio') {
            $this->setCatalogs($direction, 'Estado', $this->servicios, $this->estados);
        } else {
            $this->resetCatalogs();
        }
    }

    private function setCatalogs($direction, $opposite, $currentCatalog, $oppositeCatalog)
    {
        if ($direction === 'from') {
            $this->identityTo = $opposite;
            $this->catalogFrom = $currentCatalog;
            $this->catalogTo = $oppositeCatalog;
        } else {
            $this->identityFrom = $opposite;
            $this->catalogFrom = $oppositeCatalog;
            $this->catalogTo = $currentCatalog;
        }

        $this->from = '';
        $this->to = '';
    }

    private function resetCatalogs()
    {
        $this->identityFrom = '';
        $this->identityTo = '';
        $this->catalogFrom = [];
        $this->catalogTo = [];
        $this->from = '';
        $this->to = '';
    }

    public function estados()
    {
        $exhortosController = new ExhortosController();

        return $exhortosController->estados();
    }

    public function servicios()
    {
        $exhortosController = new ExhortosController();

        return $exhortosController->servicios();
    }

    public function search()
    {
        $type = $this->type;
        $from = $this->from;
        $to = $this->to;
        $dateDesde = $this->dateDesde;
        $dateHasta = $this->dateHasta;
        $status = $this->status == 'success' ? true : ($this->status == 'error' ? false : '');
        $exhortoOrigenId = $this->exhortoOrigenId;
        $juzgadoOrigenNombre = $this->juzgadoOrigenNombre;
        $numeroExpedienteOrigen = $this->numeroExpedienteOrigen;

        $this->dispatch(
            'search',
            type: $type,
            from: $from,
            to: $to,
            dateDesde: $dateDesde,
            dateHasta: $dateHasta,
            status: $status,
            exhortoOrigenId: $exhortoOrigenId,
            juzgadoOrigenNombre: $juzgadoOrigenNombre,
            numeroExpedienteOrigen: $numeroExpedienteOrigen
        );
    }

    public function render()
    {
        return view('livewire.exhortos.form-search-exhortos');
    }
}
