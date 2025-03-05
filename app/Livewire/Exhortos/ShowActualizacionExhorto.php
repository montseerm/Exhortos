<?php

namespace App\Livewire\Exhortos;

use Livewire\Component;

class ShowActualizacionExhorto extends Component
{
    public $actualizacion;
    public $request;
    public $response;
    public $responseData;
    public $responseError;
    public $showModal = false;

    public function mount($actualizacion)
    {
        $this->actualizacion = $actualizacion;
        $this->request = [];
        $this->response = [];
        $this->responseData = [];
        $this->responseError = [];
    }

    public function openModal()
    {
        $this->request = $this->actualizacion->request;
        $this->response = $this->actualizacion->response;
        $this->responseData = $this->actualizacion->response['data'];
        $this->responseError = $this->actualizacion->response['errors'];
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function render()
    {
        return view('livewire.exhortos.show-actualizacion-exhorto');
    }
}
