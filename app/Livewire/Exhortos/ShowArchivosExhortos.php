<?php

namespace App\Livewire\Exhortos;

use Livewire\Component;

class ShowArchivosExhortos extends Component
{
    public $archivo;
    public $response;
    public $responseDataArchivo;
    public $responseDataAcuse;
    public $responseError;
    public $showModal = false;

    public function mount($archivo)
    {
        $this->archivo = $archivo;
        $this->response = [];
        $this->responseDataArchivo = [];
        $this->responseDataAcuse = [];
        $this->responseError = [];
    }

    public function openModal()
    {
        $this->response = $this->archivo->response;
        $this->responseDataArchivo = isset($this->response['data']['archivo']) ? $this->response['data']['archivo'] : [];
        $this->responseDataAcuse = isset($this->response['data']['acuse']) ? $this->response['data']['acuse'] : [];
        $this->responseError = isset($this->response['errors']) ? $this->response['errors'] : [];
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function render()
    {
        return view('livewire.exhortos.show-archivos-exhortos');
    }
}
